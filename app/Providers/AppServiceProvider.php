<?php
declare(strict_types=1);

namespace App\Providers;

use App\Repository\ClientRepository;
use App\Repository\Contracts\IClientRepository;
use App\Repository\Contracts\ICoreConfigDataRepository;
use App\Repository\Contracts\IImportantDateRepository;
use App\Repository\Contracts\ILegalDateRepository;
use App\Repository\CoreConfigDataRepository;
use App\Repository\ImportantDateRepository;
use App\Repository\LegalDateRepository;
use Illuminate\Support\ServiceProvider;

/**
 * Class AppServiceProvider
 * @package App\Providers
 * @author Abdul Wadood
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(ICoreConfigDataRepository::class, CoreConfigDataRepository::class);
        $this->app->bind(IClientRepository::class, ClientRepository::class);
        $this->app->bind(IImportantDateRepository::class, ImportantDateRepository::class);
        $this->app->bind(ILegalDateRepository::class, LegalDateRepository::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
