<?php

declare(strict_types=1);

namespace Paulina\Promotion\Service;

use Paulina\Promotion\Repository\Contracts\IPromotionRepository;

/**
 * Class ActionService
 * @package Paulina\Promotion\Service
 * @author Abdul Wadood
 */
class ActionService
{
    private IPromotionRepository $repository;

    public function __construct(IPromotionRepository $repository)
    {
        $this->repository = $repository;
    }
}
