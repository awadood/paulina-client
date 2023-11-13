<?php

declare(strict_types=1);

namespace Paulina\Dcs\Repository\Contracts;

use App\Models\DocumentType;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class IDocTypeRepository
 * @package Paulina\Dcs\Repository\Contracts
 * @author Abdul Wadood
 */
interface IDocTypeRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\DocumentType $documentType
     * @param array $data
     */
    public function update(DocumentType $documentType, array $data): void;
}
