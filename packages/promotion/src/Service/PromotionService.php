<?php

declare(strict_types=1);

namespace Paulina\Promotion\Service;

use App\Models\Promotion;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Paulina\Customer\Repository\Contracts\ICustomerRepository;
use Paulina\Product\Repository\Contracts\IProductRepository;
use Paulina\Promotion\Exceptions\PromotionNotApplicableException;
use Paulina\Promotion\Repository\Contracts\IPromotionRepository;
use Paulina\Promotion\Transformers\PromotionTransformer;
use Paulina\Promotion\Util\Constant;
use Paulina\Service\Repository\Contracts\IServiceRepository;

/**
 * Class PromotionService
 * @package Paulina\Promotion\Service
 * @author Abdul Wadood
 */
class PromotionService
{
    private ICustomerRepository $customerRepository;
    private IProductRepository $productRepository;
    private IPromotionRepository $promotionRepository;
    private IServiceRepository $serviceRepository;

    private ActionService $actionService;
    private ConditionService $conditionService;

    public function __construct(
        ICustomerRepository $customerRepository,
        IProductRepository $productRepository,
        IPromotionRepository $promotionRepository,
        IServiceRepository $serviceRepository,
        ActionService $actionService,
        ConditionService $conditionService
    ) {
        $this->customerRepository = $customerRepository;
        $this->productRepository = $productRepository;
        $this->promotionRepository = $promotionRepository;
        $this->serviceRepository = $serviceRepository;
        $this->conditionService = $conditionService;
        $this->actionService = $actionService;
    }

    /**
     * it finds if the rule criteria is applicable to sold items.
     *
     * @param array $cart
     * @param array $conditions
     * @param string|null $aggregator
     * @param bool|null $outcome
     * @return bool
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function isApplicable(Promotion $promotion, array $services, array $products): bool
    {
        $applicable = false;
        return $applicable;
    }

    /**
     * It calculates the amount to be waived due to the applied promotions.
     *
     * @param int $clientId
     * @param int $customerId
     * @param Carbon\Carbon $billingDate
     * @param array $serviceIds
     * @param array $productIds
     * @param array $promotionIds
     * @return array the total amount and applied promotions with their amounts.
     * the array has three keys: calculations, models, total
     * @throws \Paulina\Promotion\Exceptions\PromotionNotApplicableException
     */
    public function calculatePromotionAmount(
        int $clientId,
        int $customerId,
        Carbon $billingDate,
        array $serviceIds,
        array $productIds,
        array $quantities,
        array $promotionIds
    ): array {
        $appliedPromotions = [];
        $total = 0;
        $customer = $this->customerRepository->find($customerId);
        $products = count($productIds) === 0 ? [] : $this->productRepository->list($clientId, $productIds);
        $services = count($serviceIds) === 0 ? [] : $this->serviceRepository->list($clientId, $serviceIds);
        $promotions = $this->promotionRepository->list($clientId, $promotionIds, true);

        if (count($promotions) !== count($promotionIds)) {
            throw new AuthorizationException;
        }

        $cart = [
            Constant::CONDITION_CUSTOMER => [$customer],
            Constant::CONDITION_PRODUCT => $products,
            Constant::CONDITION_SERVICE => $services,
            Constant::PRODUCT_QUANTITY => $quantities,
        ];

        foreach ($promotions as $promotion) {
            $amount = 0;
            if ($billingDate->between($promotion->from_date, $promotion->to_date)) {
                $rules = unserialize($promotion->rules_serialized);
                $anyRuleMatched = false;
                foreach ($rules as $rule) {
                    $applicable = $this->conditionService->evaluate($cart, $rule['conditions']);
                    if ($applicable) {
                        $anyRuleMatched = true;
                        $amount += $this->actionService->evaluate($cart, $rule['actions']);
                    }
                }

                if (!$anyRuleMatched) {
                    $args = ['billingDate' => $billingDate->format('M d'), 'description' => $promotion->description];
                    throw new PromotionNotApplicableException(trans('system.bill.promo_invalid', $args));
                }
            } else {
                throw new PromotionNotApplicableException(trans('system.bill.promo_out_of_date'));
            }

            $appliedPromotions['calculations'][] = [
                'id' => $promotion->id,
                'amount' => $amount,
                'name' => $promotion->name,
                'description' => $promotion->description,
            ];
            $total += $amount;
        }

        $appliedPromotions['total'] = $total;
        $appliedPromotions['models'] = fractal($promotions, PromotionTransformer::class)->toArray();
        return $appliedPromotions;
    }
}
