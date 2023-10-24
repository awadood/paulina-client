<?php

declare(strict_types=1);

namespace Paulina\Promotion\Service;

use App\Models\Promotion;
use Carbon\Carbon;
use Paulina\Booking\Repository\Contracts\IBillRepository;
use Paulina\Customer\Repository\Contracts\ICustomerRepository;
use Paulina\Product\Repository\Contracts\IProductRepository;
use Paulina\Promotion\Exceptions\PromotionNotApplicableException;
use Paulina\Promotion\Repository\Contracts\IPromotionRepository;
use Paulina\Promotion\Util\Constant;
use Paulina\Service\Repository\Contracts\IServiceRepository;

/**
 * Class PromotionService
 * @package Paulina\Promotion\Service
 * @author Abdul Wadood
 */
class PromotionService
{
    private IBillRepository $billRepository;
    private ICustomerRepository $customerRepository;
    private IProductRepository $productRepository;
    private IPromotionRepository $promotionRepository;
    private IServiceRepository $serviceRepository;

    private ActionService $actionService;
    private ConditionService $conditionService;

    public function __construct(
        IBillRepository $billRepository,
        ICustomerRepository $customerRepository,
        IProductRepository $productRepository,
        IPromotionRepository $promotionRepository,
        IServiceRepository $serviceRepository,
        ActionService $actionService,
        ConditionService $conditionService
    ) {
        $this->billRepository = $billRepository;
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
     * @throws \Paulina\Promotion\Exceptions\PromotionNotApplicableException
     */
    public function calculatePromotionAmount(
        int $clientId,
        int $customerId,
        Carbon $billingDate,
        array $serviceIds,
        array $productIds,
        array $promotionIds
    ): float {
        if (count($promotionIds) === 0) {
            return 0;
        }

        $amount = 0;
        $customer = $this->customerRepository->find($customerId);
        $products = $this->findItems($clientId, $productIds, $this->productRepository);
        $services = $this->findItems($clientId, $serviceIds, $this->serviceRepository);
        $promotions = $this->findItems($clientId, $promotionIds, $this->promotionRepository);
        $cart = [
            Constant::CONDITION_CUSTOMER => $customer,
            Constant::CONDITION_PRODUCT => $products,
            Constant::CONDITION_SERVICE => $services,
        ];

        foreach ($promotions as $promotion) {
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
        }


        return $amount;
    }

    /**
     *
     * @param int $clientId
     * @param array $ids IDs of the services or products
     * @param IProductRepository|IServiceRepository|IPromotionRepository $repository
     *
     * @return array
     */
    private function findItems(int $clientId, array $ids, IProductRepository|IServiceRepository|IPromotionRepository $repository): array
    {
        if (count($ids) === 0) {
            return [];
        }

        $criteria = [];
        foreach ($ids as $productOrServiceId) {
            $criteria[] = ['col' => 'id', 'op' => '=', 'value' => $productOrServiceId];
        }

        return $repository->search($clientId, $criteria)->all();
    }
}
