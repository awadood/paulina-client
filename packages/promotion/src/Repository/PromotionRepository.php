<?php
declare(strict_types=1);

namespace Paulina\Promotion\Repository;

use App\Models\Promotion;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\Promotion\Repository\Contracts\IPromotionRepository;

/**
 * Class PromotionRepository
 * @package Paulina\Promotion\Repository
 * @author Abdul Wadood
 */
class PromotionRepository extends BaseRepository implements IPromotionRepository
{
    protected string $model = Promotion::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return Promotion::where('client_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(Promotion $promotion, array $data): void
    {
        $promotion->update($data);
    }
}
