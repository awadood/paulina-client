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
            'promotion.id' => ['exclude_if:promotion,null', 'required', 'integer', 'gt:0'],
            'promotion.amount' => ['exclude_if:promotion,null', 'required', 'numeric', 'gt:0'],
            'tax' => ['present', 'nullable'],
            'tax.id' => ['exclude_if:tax,null', 'required', 'integer', 'gt:0'],
            'tax.amount' => ['exclude_if:tax,null', 'required', 'numeric', 'gt:0'],
            'payment.adjust_balance' => ['required', 'boolean'],
            'payment.cash' => ['required', 'numeric', 'gte:0'],
            'payment.credit_card' => ['required', 'numeric', 'gte:0'],
            'payment.debit_card' => ['required', 'numeric', 'gte:0'],
            'payment.balance' => ['required', 'numeric'],
            'tx_date' => ['required', 'date_format:Y-m-d'],
            'subtotal' => ['required', 'numeric', 'gte:0'],
            'pending' => ['required', 'numeric', 'gte:0'],
            'total' => ['required', 'numeric', 'gte:0'],
            'customer_id' => ['required', 'integer'],
            'notes' => ['string', 'nullable'],
            'gst' => ['numeric', 'nullable'],
            'vat' => ['numeric', 'nullable'],
        ];
    }
}
