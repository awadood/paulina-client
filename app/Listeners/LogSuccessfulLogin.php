<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\CoreConfig;
use App\Models\CoreConfigData;
use App\Models\Login as LoginModel;
use Carbon\Carbon;
use Illuminate\Auth\Events\Login;

/**
 * Class LogSuccessfulLogin
 * @package App\Listeners
 * @author Abdul Wadood
 */
class LogSuccessfulLogin
{
    /**
     * creates a record for login with time.
     *
     * @param Login $event
     * @return void
     */
    public function handle(Login $event)
    {
        $tz = CoreConfigData::where('core_config_code', CoreConfig::TIME_ZONE)
            ->where('client_id', session('client_id'))->pluck('config_value')->first();

        LoginModel::create([
            'login_at' => Carbon::now($tz),
            'user_id' => $event->user->id,
        ]);
    }
}
