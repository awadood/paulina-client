<?php

declare(strict_types=1);

namespace App\Repository;

use App\Models\LegalDate;
use App\Repository\Contracts\ILegalDateRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class LegalDateRepository
 * @package App\Repository
 * @author Abdul Wadood
 */
class LegalDateRepository extends BaseRepository implements ILegalDateRepository
{
    protected string $model = LegalDate::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return LegalDate::where('client_id', $clientId)->orderBy('date', 'desc')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(int $legalDateId, array $data): void
    {
        $legalDate = LegalDate::findOrFail($legalDateId);
        $legalDate->update($data);
    }
}
