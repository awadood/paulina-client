<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use App\Models\UserStatus;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;
use Paulina\User\Transformers\UserTransformer;
use Spatie\Permission\PermissionRegistrar;

/**
 * Class FortifyServiceProvider
 *
 * @package App\Providers
 * @author Abdul Wadood
 */
class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::authenticateUsing(function (Request $request) {
            $user = User::with('client')->with('permissions')
                ->where('email', $request->username)
                ->where('user_status_code', UserStatus::SYSTEM_USER)
                ->where('client_id', '<>', null)
                ->first();

            //TODO I should add set team id, user transformation must not be here.
            //TODO user data and user profile APIs must be replaced with /user that
            //returns authenticated user and ensures the transformed user is set in session.

            //as it is needed to load permissions in transformer therefore we are setting team id.
            app(PermissionRegistrar::class)->setPermissionsTeamId($user->client_id ?? 0);

            $transformedUser = fractal($user, UserTransformer::class)->toArray();

            // set session values here if any.
            session(['user_id' => $user->id]);
            session(['client_id' => $user->client?->id]);
            session(['user' => $transformedUser]);

            if ($user && Hash::check($request->password, $user->password)) {
                return $user;
            }
        });
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::email())) . '|' . $request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }
}
