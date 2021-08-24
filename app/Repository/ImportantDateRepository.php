<?php
declare(strict_types=1);

namespace App\Repository;

use App\Models\ImportantDate;
use App\Repository\Contracts\IImportantDateRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ImportantDateRepository
 * @package App\Repository
 * @author Abdul Wadood
 */
class ImportantDateRepository extends BaseRepository implements IImportantDateRepository
{
    protected string $model = ImportantDate::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return ImportantDate::where('client_id', $clientId)->orderBy('active', 'desc')->orderBy('title')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(int $importantDateId, array $data): void
    {
        $importantDate = ImportantDate::findOrFail($importantDateId);
        $importantDate->update($data);
    }
}
