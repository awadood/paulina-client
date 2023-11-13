<?php

declare(strict_types=1);

namespace Paulina\Marketing\Repository;

use App\Models\MarketingDate;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Marketing\Repository\Contracts\IMarketingDateRepository;

/**
 * Class MarketingDateRepository
 * @package App\Repository
 * @author Abdul Wadood
 */
class MarketingDateRepository extends BaseRepository implements IMarketingDateRepository
{
    protected string $model = MarketingDate::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return MarketingDate::where('client_id', $clientId)->orderBy('date', 'desc')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(int $marketingDateId, array $data): void
    {
        $marketingDate = MarketingDate::findOrFail($marketingDateId);
        $marketingDate->update($data);
    }
}
