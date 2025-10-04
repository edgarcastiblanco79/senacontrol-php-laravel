<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;                    // <-- NUEVO
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Contracts\RegisterResponse;        // <-- NUEVO

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        /**
         * Acciones por defecto de Fortify
         */
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        /**
         * Rate limiters requeridos por Fortify
         */
        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->email;
            return Limit::perMinute(5)->by($email.$request->ip());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        /**
         * Vistas personalizadas
         */
        Fortify::loginView(fn () => view('auth.login'));
        Fortify::registerView(fn () => view('auth.register'));

        /**
         * Autenticación personalizada con verificación de estatus
         */
        Fortify::authenticateUsing(function (Request $request) {
            $user = User::with('usuario')->where('email', $request->email)->first();

            if (! $user || ! Hash::check($request->password, $user->password)) {
                return null;
            }

            $estatus = optional($user->usuario)->estatus;
            if (strtoupper((string) $estatus) !== 'ACTIVO') {
                throw ValidationException::withMessages([
                    Fortify::username() => __('Tu cuenta está inactiva. Un administrador debe activarla.'),
                ]);
            }

            return $user;
        });

        /**
         * 🔁 Redirección después del registro:
         * - Asegura que NO quede logueado.
         * - Envía al login con un mensaje.
         */
        $this->app->singleton(RegisterResponse::class, function () {
            return new class implements RegisterResponse {
                public function toResponse($request)
                {
                    // Por si Fortify dejó la sesión iniciada, cerrarla.
                    Auth::logout();

                    return redirect()
                        ->route('login')
                        ->with('status', 'Cuenta creada correctamente. Un administrador debe activarla para que puedas iniciar sesión.');
                }
            };
        });
    }
}
