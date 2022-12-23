<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | System Level Language Lines
    |--------------------------------------------------------------------------
    |
    */
    'gender' => [
        'female' => 'Female',
        'male' => 'Male',
        'neuter' => 'Neuter',
        'undisclosed' => 'Undisclosed',
    ],

    'bill' => [
        'narration' => 'System generated bill',
        'invalid_products' => 'Illegal access to products',
        'invalid_services' => 'Illegal access to services',
        'no_item_found' => 'No item found for billing',
        'invalid_journal' => 'Invalid journal entry debit=:debit and credit=:credit',
        'price_mismatch' => 'Price for billable items in payload mismatches with system\'s price',
    ],
    'product' => [
        'out_of_stock' => 'Product is out of stock'
    ],
];
