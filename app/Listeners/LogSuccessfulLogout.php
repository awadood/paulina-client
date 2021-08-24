<?php
declare(strict_types=1);

namespace App\Listeners;

use App\Models\CoreConfigData;
use App\Models\Login;
use App\Util\Constant;
use Illuminate\Auth\Events\Logout;
use Carbon\Carbon;

/**
 * Class LogSuccessfulLogout
 * @package App\Listeners
 * @author Abdul Wadood
 */
class LogSuccessfulLogout
{
    /**
     * Updates the logout time.
     *
     * @param  Logout  $event
     * @return void
     */
    public function handle(Logout $event)
    {
        $tz = CoreConfigData::where('core_config_code', Constant::CONFIG_TIME_ZONE)
            ->where('client_id', session('client_id'))->pluck('config_value')->first();

        $lastLogin = Login::where('user_id', $event->user->id)->latest('login_at')->first();
        $lastLogin->update(['logout_at' => Carbon::now($tz)]);
    }
}
