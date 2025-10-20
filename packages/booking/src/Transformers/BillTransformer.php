<?php

declare(strict_types=1);

namespace Paulina\Booking\Transformers;

use App\Models\Bill;
use Carbon\Carbon;
use League\Fractal\TransformerAbstract;

/**
 * Class BillTransformer
 * @package Paulina\Bill\Transformers
 * @author Abdul Wadood
 */
class BillTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\Bill $bill
     * @return array
     */
    public function transform(Bill $bill): array
    {
        return [
            'id' => $bill->id,
            'billing_date' => $bill->billing_date,
            'tx_year_month' => $bill->tx_year_month,
            'subtotal' => $bill->subtotal,
            'discount' => $bill->discount,
            'promotion' => $bill->promotion,
            'tax' => $bill->tax,
            'previous_balance' => $bill->previous_balance,
            'total' => $bill->total,
            'cash' => $bill->cash,
            'credit_card' => $bill->credit_card,
            'debit_card' => $bill->debit_card,
            'balance' => $bill->balance,
            'adjust_balance' => $bill->adjust_balance,
            'is_canceled' => $bill->is_canceled,
            'is_closed' => $bill->is_closed,
            'notes' => $bill->notes,
            'user_name' => $bill->user_name,
            'bookings_serialized' => $bill->bookings_serialized !== null ? unserialize($bill->bookings_serialized) : null,
            'discount_serialized' => $bill->discount_serialized !== null ? unserialize($bill->discount_serialized) : null,
            'promotions_serialized' => $bill->promotions_serialized !== null ? unserialize($bill->promotions_serialized) : null,
            'products_serialized' => $bill->products_serialized !== null ? unserialize($bill->products_serialized) : null,
            'taxes_serialized' => $bill->taxes_serialized !== null ? unserialize($bill->taxes_serialized) : null,
            'package' => $bill->package_serialized !== null ? unserialize($bill->package_serialized) : null,
            'package_id' => $bill->package_id,
            'customer_id' => $bill->customer_id,
            'customer_name' => $bill->customer->name,
            'contact_number' => $bill->customer->contact_number,
            'user_id' => $bill->user_id,
            'client_id' => $bill->client_id,
            'created_at' => (new Carbon($bill->created_at))->toDateTimeString(),
            'updated_at' => (new Carbon($bill->updated_at))->toDateTimeString(),
        ];
    }
}
