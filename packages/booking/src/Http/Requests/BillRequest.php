<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Paulina\Booking\Http\Rules\ProductItemsRule;
use Paulina\Booking\Http\Rules\ServiceItemsRule;

/**
 * Class BillRequest
 * @package Paulina\Booking\Http\Requests
 * @author Abdul Wadood
 */
class BillRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'services' => ['present', 'array', new ServiceItemsRule],
            'products' => ['present', 'array', new ProductItemsRule],
            'discount' => ['present', 'nullable'],
            'discount.id' => ['exclude_if:discount,null', 'required', 'integer', 'gt:0'],
            'discount.amount' => ['exclude_if:discount,null', 'required', 'numeric', 'gt:0'],
            'promotion' => ['present', 'nullable'],
            //TODO decide whether or not to include zero amount promotion
            'promotion.total' => ['exclude_if:promotion,null', 'required', 'numeric', 'gt:0'],
            'promotion.promotions.*.id' => ['exclude_if:promotion,null', 'required', 'integer', 'gt:0'],
            'promotion.promotions.*.amount' => ['exclude_if:promotion,null', 'required', 'numeric', 'gt:0'],
            'tax' => ['present', 'nullable', 'numeric', 'gt:0'],
            'payment.adjust_balance' => ['required', 'boolean'],
            'payment.cash' => ['required', 'numeric', 'gte:0'],
            'payment.credit_card' => ['required', 'numeric', 'gte:0'],
            'payment.debit_card' => ['required', 'numeric', 'gte:0'],
            'payment.balance' => ['required', 'numeric'],
            'subtotal' => ['required', 'numeric', 'gte:0'],
            'pending' => ['required', 'numeric', 'gte:0'],
            'total' => ['required', 'numeric', 'gte:0'],
            'tx_date' => ['required', 'date_format:Y-m-d'],
            'customer_id' => ['required', 'integer'],
            'notes' => ['string', 'nullable'],
        ];
    }
}
