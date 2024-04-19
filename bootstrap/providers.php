<?php

return [
    // Laravel IDE helper
    Barryvdh\LaravelIdeHelper\IdeHelperServiceProvider::class,

    // Application Service Providers
    App\Providers\AppServiceProvider::class,
    App\Providers\FortifyServiceProvider::class,
    App\Providers\TelescopeServiceProvider::class,
    //Spatie\Permission\PermissionServiceProvider::class, docs says it is optional, i will check if it is true

    // Package Service Providers
    Paulina\Accounts\Providers\AccountsServiceProvider::class,
    Paulina\Booking\Providers\BookingServiceProvider::class,
    Paulina\Coa\Providers\CoaServiceProvider::class,
    Paulina\Customer\Providers\CustomerServiceProvider::class,
    Paulina\Dates\Providers\DatesServiceProvider::class,
    Paulina\Discount\Providers\DiscountServiceProvider::class,
    Paulina\Dcs\Providers\DcsServiceProvider::class,
    Paulina\Ems\Providers\EmsServiceProvider::class,
    Paulina\Expense\Providers\ExpenseServiceProvider::class,
    Paulina\Marketing\Providers\MarketingServiceProvider::class,
    Paulina\Payroll\Providers\PayrollServiceProvider::class,
    Paulina\Product\Providers\ProductServiceProvider::class,
    Paulina\Promotion\Providers\PromotionServiceProvider::class,
    Paulina\Schedule\Providers\ScheduleServiceProvider::class,
    Paulina\Service\Providers\ServiceProvider::class,
    Paulina\Survey\Providers\SurveyServiceProvider::class,
    Paulina\Tax\Providers\TaxServiceProvider::class,
    Paulina\User\Providers\UserProvider::class,
];
