<?php

declare(strict_types=1);

namespace Paulina\Booking\Service;

use Paulina\Schedule\Repository\Contracts\IWorkScheduleRepository;

/**
 * Class AgendaService
 * @package Paulina\Booking\Service
 * @author Abdul Wadood
 */
class AgendaService
{
    private IWorkScheduleRepository $repository;

    public function __construct(IWorkScheduleRepository $repository)
    {
        $this->repository = $repository;
    }
}
