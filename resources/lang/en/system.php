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
        'calc_mismatch' => 'Value for :item in payload :payloadAmount mismatches with system\'s calculated :systemAmount',
        'promo_invalid' => 'None of the rules of the selected promotion is applicable to sold items',
        'promo_out_of_date' => 'The billing date :billingDate is out of start and end dates of the promotion (:description)',
    ],
    'refund' => [
        'bill_not_found' => 'Bill not found for the given data',
        'item_not_found' => 'Service or product is not found in the billed items',
        'ineligible_discount' => 'Discounts of fixed amount cannot be refunded. Consider cancelling the bill!',
        'promotional_item' => 'Item(s) under promotion cannot be refunded. Consider cancelling the bill!',
    ],
    'product' => [
        'out_of_stock' => 'Product is out of stock'
    ],
];
