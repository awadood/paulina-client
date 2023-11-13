<?php

declare(strict_types=1);

namespace Paulina\Dcs\Repository;

use App\Models\DocumentType;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Dcs\Repository\Contracts\IDocTypeRepository;

/**
 * Class DocTypeRepository
 * @package Paulina\Dcs\Repository
 * @author Abdul Wadood
 */
class DocTypeRepository extends BaseRepository implements IDocTypeRepository
{
    protected string $model = DocumentType::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return DocumentType::where('client_id', $clientId)->orderBy('active', 'desc')->orderBy('title')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(DocumentType $documentType, array $data): void
    {
        $documentType->update($data);
    }
}
