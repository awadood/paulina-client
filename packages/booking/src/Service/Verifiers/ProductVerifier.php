<?php

declare(strict_types=1);

namespace Paulina\Booking\Service\Verifiers;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Paulina\Booking\Exceptions\BillableNotFoundException;
use Paulina\Booking\Exceptions\OutOfStockException;
use Paulina\Booking\Exceptions\PriceMismatchException;
use Paulina\Booking\Repository\Contracts\IBillRepository;

/**
 * Ensures the products belong to the client. It makes sure the product
 * is in stock. If not then throws an OutOfStockException.
 *
 * @package Paulina\Booking\Service\Verifiers
 * @author Abdul Wadood
 */
class ProductVerifier
{
    private IBillRepository $billRepository;

    public function __construct(IBillRepository $billRepository)
    {
        $this->billRepository = $billRepository;
    }

    /**
     * Ensures the products belong to the client. It makes sure the product 
     * is in stock. If not then throws an OutOfStockException. It also verifies
     * that the price is calculated correctly.
     *
     * @param int $clientId
     * @param array $productsToBill
     * @return \Illuminate\Database\Eloquent\Collection<ProductStockItemStatus>
     * the billable products
     * @throws \Paulina\Boooking\Exceptions\OutOfStockException
     */
    public function verify(int $clientId, array $productsToBill): Collection
    {
        // do not proceed if there is no product
        if (count($productsToBill) === 0) {
            return new Collection([]);
        }

        $stockItemStatuses = $this->doesBelongToClient($clientId, $productsToBill);

        $this->isInStock($stockItemStatuses, $productsToBill);

        $this->isPriceCorrect($stockItemStatuses, $productsToBill);

        return $stockItemStatuses;
    }

    /**
     * checks if the all the given products belong to the client.
     *
     * @param int $clientId
     * @param array $productsToBill
     * @return \Illuminate\Database\Eloquent\Collection
     * the billable products found in the database
     */
    private function doesBelongToClient(int $clientId, array $productsToBill): Collection
    {
        $productIds = collect($productsToBill)->pluck('product_id')->all();

        //check if products belong to client and are in stock
        $stockItemStatuses = $this->billRepository->findBillableProducts($clientId, $productIds);

        //ensure the number of given products equals the found products from database.
        if ($stockItemStatuses->count() !== count($productsToBill)) {
            throw new BillableNotFoundException(trans('system.bill.invalid_products'));
        }

        return $stockItemStatuses;
    }

    /**
     * check if the products are available in stock.
     *
     * @param Illuminate\Database\Eloquent\Collection<ProductStockItemStatus> $stockItemStatuses
     * @param array $productsToBill
     * @throws \Paulina\Booking\Exceptions\OutOfStockException if any product
     * is out of stock
     */
    private function isInStock(Collection $stockItemStatuses, array $productsToBill)
    {
        $quantities = collect($productsToBill)->pluck('product_id', 'quantity')->all();
        foreach ($stockItemStatuses as $status) {
            foreach ($quantities as $productId => $quantity) {
                if ($status->product_id === $productId) {
                    if ($status->quantity < $quantity) {
                        throw new OutOfStockException(trans('system.product.out_of_stock'));
                    }
                }
            }
        }
    }

    /**
     * check if the price for products is calculated correctly.
     *
     * @param Illuminate\Database\Eloquent\Collection<ProductStockItemStatus> $stockItemStatuses
     * @param array $productsToBill
     */
    private function isPriceCorrect(Collection $stockItemStatuses, array $productsToBill)
    {
        //check if the price is calculated correctly
        foreach ($stockItemStatuses as $stockItem) {
            $product = Arr::first($productsToBill, function ($value, $key) use ($stockItem) {
                return $value['product_id'] === $stockItem->product_id;
            });

            $validPrice = $product['quantity'] * $stockItem->retail_price;
            if (round($validPrice, 2) !== round($product['final_price'], 2)) {
                $args = [
                    'item' => 'product(s)',
                    'payloadAmount' => round($product['final_price'], 2),
                    'systemAmount' => round($validPrice, 2),
                ];
                throw new PriceMismatchException(trans('system.bill.price_mismatch', $args));
            }
        }
    }
}
