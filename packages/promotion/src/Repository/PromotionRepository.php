<?php

declare(strict_types=1);

namespace Paulina\Promotion\Repository;

use App\Models\Promotion;
use App\Models\PromotionStatus;
use App\Repository\BaseRepository;
use Carbon\Carbon;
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
        $data['rules_serialized'] = serialize($data['rules_serialized']);
        $promotion->update($data);
    }

    /**
     * @inheritDoc
     */
    public function stop(Promotion $promotion): void
    {
        $promotion->update(['status' => PromotionStatus::STOPPED]);
    }

    /**
     * @inheritDoc
     */
    public function createPromotion(int $clientId, array $data): Promotion
    {
        $start = new Carbon($data['from_date']);
        $end = new Carbon($data['to_date']);
        $today = new Carbon();

        $data['status'] = $start->isBefore($today) ? PromotionStatus::ONGOING : PromotionStatus::SCHEDULED;
        if ($end->isBefore($today)) {
            $data['status'] = PromotionStatus::COMPLETED;
        }
        $data['client_id'] = $clientId;
        $data['rules_serialized'] = serialize($data['rules_serialized']);
        $data['active'] = true;

        return Promotion::create($data);
    }
}
