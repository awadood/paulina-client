<?php

return [

    'models' => [

        /*
         * When using the "HasPermissions" trait from this package, we need to know which
         * Eloquent model should be used to retrieve your permissions. Of course, it
         * is often just the "Permission" model but you may use whatever you like.
         *
         * The model you want to use as a Permission model needs to implement the
         * `Spatie\Permission\Contracts\Permission` contract.
         */

        'permission' => Spatie\Permission\Models\Permission::class,

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * Eloquent model should be used to retrieve your roles. Of course, it
         * is often just the "Role" model but you may use whatever you like.
         *
         * The model you want to use as a Role model needs to implement the
         * `Spatie\Permission\Contracts\Role` contract.
         */

        'role' => Spatie\Permission\Models\Role::class,

    ],

    'table_names' => [

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your roles. We have chosen a basic
         * default value but you may easily change it to any table you like.
         */

        'roles' => 'roles',

        /*
         * When using the "HasPermissions" trait from this package, we need to know which
         * table should be used to retrieve your permissions. We have chosen a basic
         * default value but you may easily change it to any table you like.
         */

        'permissions' => 'permissions',

        /*
         * When using the "HasPermissions" trait from this package, we need to know which
         * table should be used to retrieve your models permissions. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        'model_has_permissions' => 'model_has_permissions',

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your models roles. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        'model_has_roles' => 'model_has_roles',

        /*
         * When using the "HasRoles" trait from this package, we need to know which
         * table should be used to retrieve your roles permissions. We have chosen a
         * basic default value but you may easily change it to any table you like.
         */

        'role_has_permissions' => 'role_has_permissions',
    ],

    'column_names' => [
        /*
         * Change this if you want to name the related pivots other than defaults
         */
        'role_pivot_key' => null, //default 'role_id',
        'permission_pivot_key' => null, //default 'permission_id',

        /*
         * Change this if you want to name the related model primary key other than
         * `model_id`.
         *
         * For example, this would be nice if your primary keys are all UUIDs. In
         * that case, name this `model_uuid`.
         */

        'model_morph_key' => 'model_id',

        /*
         * Change this if you want to use the teams feature and your related model's
         * foreign key is other than `team_id`.
         */

        'team_foreign_key' => 'team_id',
    ],

    /*
     * When set to true, the method for checking permissions will be registered on the gate.
     * Set this to false if you want to implement custom logic for checking permissions.
     */

    'register_permission_check_method' => true,

    /*
     * When set to true, Laravel\Octane\Events\OperationTerminated event listener will be registered
     * this will refresh permissions on every TickTerminated, TaskTerminated and RequestTerminated
     * NOTE: This should not be needed in most cases, but an Octane/Vapor combination benefited from it.
     */
    'register_octane_reset_listener' => false,

    /*
     * Teams Feature.
     * When set to true the package implements teams using the 'team_foreign_key'.
     * If you want the migrations to register the 'team_foreign_key', you must
     * set this to true before doing the migration.
     * If you already did the migration then you must make a new migration to also
     * add 'team_foreign_key' to 'roles', 'model_has_roles', and 'model_has_permissions'
     * (view the latest version of this package's migration file)
     */

    'teams' => true,

    /*
     * Passport Client Credentials Grant
     * When set to true the package will use Passports Client to check permissions
     */

    'use_passport_client_credentials' => false,

    /*
     * When set to true, the required permission names are added to exception messages.
     * This could be considered an information leak in some contexts, so the default
     * setting is false here for optimum safety.
     */

    'display_permission_in_exception' => false,

    /*
     * When set to true, the required role names are added to exception messages.
     * This could be considered an information leak in some contexts, so the default
     * setting is false here for optimum safety.
     */

    'display_role_in_exception' => false,

    /*
     * By default wildcard permission lookups are disabled.
     * See documentation to understand supported syntax.
     */

    'enable_wildcard_permission' => false,

    /*
     * The class to use for interpreting wildcard permissions.
     * If you need to modify delimiters, override the class and specify its name here.
     */
    // 'permission.wildcard_permission' => Spatie\Permission\WildcardPermission::class,

    /* Cache-specific settings */

    'cache' => [

        /*
         * By default all permissions are cached for 24 hours to speed up performance.
         * When permissions or roles are updated the cache is flushed automatically.
         */

        'expiration_time' => \DateInterval::createFromDateString('24 hours'),

        /*
         * The cache key used to store all permissions.
         */

        'key' => 'spatie.permission.cache',

        /*
         * You may optionally indicate a specific cache driver to use for permission and
         * role caching using any of the `store` drivers listed in the cache.php config
         * file. Using 'default' here means to use the `default` set in cache.php.
         */

        'store' => 'default',
    ],
    /*
     * It contains the complete list of permissions for the whole system which
     * can be assigned to any role or user. The reason for containing key i.e
     * route is because each permission is a route name.
     */

    'route' => [
        'client' => [
            // Client's permissions
            'core-config-data-index' => 'Read Configuration',
            'update-currency' => 'Change Currency',
            'update-fiscal-year-month' => 'Change Fiscal Year Month',
            'update-month-closing-date' => 'Change Month Closing Date',
            'update-time-slot-length' => 'Change Time Slot Duration',
            'update-time-zone' => 'Change Time Zone',
            'update-color-code' => 'Change Company Color',
            'update-span-rate-cc' => 'Change Deduction Rate of Credit Card',
            'update-span-rate-dc' => 'Change Deduction Rate of Debit Card',
            'update-gst-rate' => 'Change GST Rate',
            'update-vat-rate' => 'Change VAT Rate',

            'create-admin-user' => 'Create Admin User',
            'create-client-user' => 'Create Client User',
            'create-employee-user' => 'Create Employee User',

            'client-branch-index' => 'List Branches',
            'client-branch-store' => 'Create Branch',
            'client-branch-show' => 'View Branch',
            'client-branch-update' => 'Update Branch',
            'client-branch-destroy' => 'Delete Branch',

            'user-index' => 'List Users',
            'user-store' => 'Create User',
            'user-show' => 'View User',
            'user-update' => 'Update User',
            'user-destroy' => 'Delete User',
            'user-role-index' => 'List User Roles',
            'user-role-store' => 'Create User Role',
            'user-role-show' => 'View User Role',
            'user-role-update' => 'Update User Role',
            'user-role-destroy' => 'Delete User Role',
            'service-group-index' => 'List Service Groups',
            'service-group-store' => 'Create Service Group',
            'service-group-show' => 'View Service Group',
            'service-group-update' => 'Update Service Group',
            'service-group-destroy' => 'Delete Service Group',
            'service-index' => 'List Services',
            'service-search' => 'Search Services',
            'service-store' => 'Create Service',
            'service-show' => 'View Service',
            'service-update' => 'Update Service',
            'service-destroy' => 'Delete Service',

            'customer-group-index' => 'List Customer Groups',
            'customer-group-store' => 'Create Customer Group',
            'customer-group-show' => 'View Customer Group',
            'customer-group-update' => 'Update Customer Group',
            'customer-group-destroy' => 'Delete Customer Group',
            'customer-index' => 'List Customers',
            'customer-search' => 'Search Customers',
            'customer-store' => 'Create Customer',
            'customer-show' => 'View Customer',
            'customer-update' => 'Update Customer',
            'customer-destroy' => 'Delete Customer',

            'date-type-index' => 'List Date Types',
            'date-type-store' => 'Create Date Type',
            'date-type-show' => 'View Date Type',
            'date-type-update' => 'Update Date Type',
            'date-type-destroy' => 'Delete Date Type',
            'document-type-index' => 'List Document Types',
            'document-type-store' => 'Create Document Type',
            'document-type-show' => 'View Document Type',
            'document-type-update' => 'Update Document Type',
            'document-type-destroy' => 'Delete Document Type',
            'legal-date-index' => 'List Legal Dates',
            'legal-date-store' => 'Create Legal Date',
            'legal-date-show' => 'View Legal Date',
            'legal-date-update' => 'Update Legal Date',
            'legal-date-destroy' => 'Delete Legal Date',
            'discount-index' => 'List Discounts',
            'discount-store' => 'Create Discount',
            'discount-show' => 'View Discount',
            'discount-update' => 'Update Discount',
            'discount-destroy' => 'Delete Discount',
            'expense-index' => 'List Expense Dates',
            'expense-store' => 'Create Expense Date',
            'expense-show' => 'View Expense Date',
            'expense-update' => 'Update Expense Date',
            'expense-destroy' => 'Delete Expense Date',
            'marketing-date-index' => 'List Marketing Dates',
            'marketing-date-store' => 'Create Marketing Date',
            'marketing-date-show' => 'View Marketing Date',
            'marketing-date-update' => 'Update Marketing Date',
            'marketing-date-destroy' => 'Delete Marketing Date',
            'marketing-project-index' => 'List Marketing Projects',
            'marketing-project-store' => 'Create Marketing Project',
            'marketing-project-show' => 'View Marketing Project',
            'marketing-project-update' => 'Update Marketing Project',
            'marketing-project-destroy' => 'Delete Marketing Project',
            'schedule-index' => 'List Schedules',
            'schedule-find' => 'Find Schedule By Date',
            'schedule-store' => 'Create Schedule',
            'schedule-show' => 'View Schedule',
            'schedule-update' => 'Update Schedule',
            'schedule-destroy' => 'Delete Schedule',
            'schedule-hour-timeline' => 'View Timeline',
            'tax-index' => 'List Taxes',
            'tax-store' => 'Create Tax',
            'tax-show' => 'View Tax',
            'tax-update' => 'Update Tax',
            'tax-destroy' => 'Delete Tax',

            'salary-allowance-index' => 'List Salary Allowances',
            'salary-allowance-store' => 'Create Salary Allowance',
            'salary-allowance-show' => 'View Salary Allowance',
            'salary-allowance-update' => 'Update Salary Allowance',
            'salary-allowance-destroy' => 'Delete Salary Allowance',
            'salary-bonus-index' => 'List Salary Bonuses',
            'salary-bonus-store' => 'Create Salary Bonus',
            'salary-bonus-show' => 'View Salary Bonus',
            'salary-bonus-update' => 'Update Salary Bonus',
            'salary-bonus-destroy' => 'Delete Salary Bonus',
            'salary-deduction-index' => 'List Salary Deductions',
            'salary-deduction-store' => 'Create Salary Deduction',
            'salary-deduction-show' => 'View Salary Deduction',
            'salary-deduction-update' => 'Update Salary Deduction',
            'salary-deduction-destroy' => 'Delete Salary Deduction',
            'salary-increment-index' => 'List Salary Increments',
            'salary-increment-store' => 'Create Salary Increment',
            'salary-increment-show' => 'View Salary Increment',
            'salary-increment-update' => 'Update Salary Increment',
            'salary-increment-destroy' => 'Delete Salary Increment',

            'allowance-index' => 'List Allowances',
            'allowance-store' => 'Create Allowance',
            'allowance-show' => 'View Allowance',
            'allowance-update' => 'Update Allowance',
            'allowance-destroy' => 'Delete Allowance',
            'bonus-index' => 'List Bonuses',
            'bonus-store' => 'Create Bonus',
            'bonus-show' => 'View Bonus',
            'bonus-update' => 'Update Bonus',
            'bonus-destroy' => 'Delete Bonus',
            'deduction-index' => 'List Deductions',
            'deduction-store' => 'Create Deduction',
            'deduction-show' => 'View Deduction',
            'deduction-update' => 'Update Deduction',
            'deduction-destroy' => 'Delete Deduction',
            'department-index' => 'List Departments',
            'department-store' => 'Create Department',
            'department-show' => 'View Department',
            'department-update' => 'Update Department',
            'department-destroy' => 'Delete Department',
            'dependant-index' => 'List Dependants',
            'dependant-store' => 'Create Dependant',
            'dependant-show' => 'View Dependant',
            'dependant-update' => 'Update Dependant',
            'dependant-destroy' => 'Delete Dependant',
            'designation-index' => 'List Designations',
            'designation-store' => 'Create Designation',
            'designation-show' => 'View Designation',
            'designation-update' => 'Update Designation',
            'designation-destroy' => 'Delete Designation',
            'education-level-index' => 'List Education Levels',
            'education-level-store' => 'Create Education Level',
            'education-level-show' => 'View Education Level',
            'education-level-update' => 'Update Education Level',
            'education-level-destroy' => 'Delete Education Level',
            'employee-index' => 'List Employees',
            'specialist-index' => 'List Specialists',
            'employee-store' => 'Create Employee',
            'employee-show' => 'View Employee',
            'employee-update' => 'Update Employee',
            'employee-destroy' => 'Delete Employee',
            'employee-date-index' => 'List Employee Dates',
            'employee-date-store' => 'Create Employee Date',
            'employee-date-show' => 'View Employee Date',
            'employee-date-update' => 'Update Employee Date',
            'employee-date-destroy' => 'Delete Employee Date',
            'employee-leave-index' => 'List Employee Leaves',
            'employee-leave-store' => 'Create Employee Leave',
            'employee-leave-show' => 'View Employee Leave',
            'employee-leave-update' => 'Update Employee Leave',
            'employee-leave-destroy' => 'Delete Employee Leave',
            'gratuity-demand-index' => 'List Gratuity Demands',
            'gratuity-demand-store' => 'Create Gratuity Demand',
            'gratuity-demand-show' => 'View Gratuity Demand',
            'gratuity-demand-update' => 'Update Gratuity Demand',
            'gratuity-demand-destroy' => 'Delete Gratuity Demand',
            'employee-increment-index' => 'List Employee Increments',
            'employee-increment-store' => 'Create Employee Increment',
            'employee-increment-show' => 'View Employee Increment',
            'employee-increment-update' => 'Update Employee Increment',
            'employee-increment-destroy' => 'Delete Employee Increment',
            'leave-index' => 'List Leaves',
            'leave-store' => 'Create Leave',
            'leave-show' => 'View Leave',
            'leave-update' => 'Update Leave',
            'leave-destroy' => 'Delete Leave',

            'product-group-index' => 'List Product Groups',
            'product-group-store' => 'Create Product Group',
            'product-group-show' => 'View Product Group',
            'product-group-update' => 'Update Product Group',
            'product-group-destroy' => 'Delete Product Group',
            'product-index' => 'List Products',
            'product-store' => 'Create Product',
            'product-show' => 'View Product',
            'product-update' => 'Update Product',
            'product-destroy' => 'Delete Product',
            'stock-index' => 'List Stocks',
            'stock-store' => 'Create Stock',
            'stock-show' => 'View Stock',
            'stock-update' => 'Update Stock',
            'stock-destroy' => 'Delete Stock',
            'stock-item-index' => 'List Stock Items',
            'stock-item-store' => 'Create Stock Item',
            'stock-item-show' => 'View Stock Item',
            'stock-item-update' => 'Update Stock Item',
            'stock-item-destroy' => 'Delete Stock Item',

            'promotion-index' => 'List Promotions',
            'promotion-store' => 'Create Promotion',
            'promotion-show' => 'View Promotion',
            'promotion-update' => 'Update Promotion',
            'promotion-destroy' => 'Delete Promotion',
            'coupon-index' => 'List Coupons',
            'coupon-store' => 'Create Coupon',
            'coupon-show' => 'View Coupon',
            'coupon-update' => 'Update Coupon',
            'coupon-destroy' => 'Delete Coupon',

            'booking-agenda' => 'View Agenda',
            'booking-store' => 'Create Booking',
            'booking-show' => 'Find Booking',
            'booking-update' => 'Update Booking',
            'change-specialist-time' => 'Update Specialist and Booking Time',
            'change-booking-state' => 'Change Booking State',
            'change-payment-status' => 'Change Payment Status',
            'bill-show-billables' => 'Find Billable Bookings',
            'bill-calculate-promotion' => 'Calculate Promotion Amount',
            'bill-open-bills' => 'List Open Bills',
            'bill-canceled-bills' => 'List Canceled Bills',
            'bill-recent-bills' => 'List Recently Closed Bills',
            'bill-create' => 'Create Bill',
            'bill-show' => 'Show Bill',
            'bill-refund' => 'Refund Item',
            'bill-cancel' => 'Cancel Bill',
        ],
    ],
];
