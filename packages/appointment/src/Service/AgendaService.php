<?php
declare(strict_types=1);

namespace Paulina\Appointment\Service;

use Paulina\Schedule\Repository\Contracts\IWorkScheduleRepository;

/**
 * Class AgendaService
 * @package Paulina\Appointment\Service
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
