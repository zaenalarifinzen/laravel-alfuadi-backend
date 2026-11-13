<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Http\Responses\VerifyEmailResponse;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Contracts\VerifyEmailResponse as VerifyEmailResponseContract;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(
            VerifyEmailResponseContract::class,
            VerifyEmailResponse::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())) . '|' . $request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        Fortify::loginView(function (Request $request) {
            $redirect = $this->validatedLocalRedirect($request->query('redirect'));

            if ($redirect && !$request->session()->has('url.intended')) {
                $request->session()->put('url.intended', $redirect);
            }

            return view('pages.auth.login');
        });

        Fortify::registerView(function () {
            return view('pages.auth.register');
        });

        Fortify::requestPasswordResetLinkView(function () {
            return view('pages.auth.forgot-password');
        });

        Fortify::resetPasswordView(function ($request) {
            return view('pages.auth.reset-password', ['request' => $request]);
        });

        Fortify::verifyEmailView(function () {
            return view('pages.auth.email-verification');
        });
    }

    private function validatedLocalRedirect(mixed $destination): ?string
    {
        if (
            !is_string($destination)
            || !str_starts_with($destination, '/')
            || str_starts_with($destination, '//')
            || str_contains($destination, '\\')
            || preg_match('/[\x00-\x20\x7f]/', $destination)
        ) {
            return null;
        }

        $decoded = $destination;

        for ($i = 0; $i < 3; $i++) {
            $decoded = rawurldecode($decoded);

            if (
                !str_starts_with($decoded, '/')
                || str_starts_with($decoded, '//')
                || str_contains($decoded, '\\')
                || preg_match('/[\x00-\x20\x7f]/', $decoded)
            ) {
                return null;
            }
        }

        return $destination;
    }
}
