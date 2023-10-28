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
    public function list(int $clientId, array $promotionIds = [], bool $active = null): Collection|static
    {
        $builder = Promotion::where('client_id', $clientId);
        if (count($promotionIds) > 0) {
            $builder->whereIn('id', $promotionIds);
        }
        if ($active !== null) {
            $builder->where('active', $active);
        }
        return $builder->orderBy('name')->orderBy('description')->get();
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
    public function updatePatch(Promotion $promotion, string $patch, array $data): void
    {
        $columns = null;
        $now = Carbon::now();
        switch ($patch) {
            case 'renew':
                $start = new Carbon($data['from_date']);
                $end = new Carbon($data['to_date']);
                $columns['status'] = $start->isBefore($now) ? PromotionStatus::ONGOING : PromotionStatus::SCHEDULED;
                $columns['status'] = $end->isBefore($now) ? PromotionStatus::COMPLETED : $columns['status'];
                $columns['from_date'] = $data['from_date'];
                $columns['to_date'] = $data['to_date'];
                break;
            case 'start':
                $end = new Carbon($promotion->to_date);
                $columns['status'] = $end->isBefore($now) ? PromotionStatus::COMPLETED : PromotionStatus::ONGOING;
                break;
            case 'stop':
                $columns = ['status' => PromotionStatus::STOPPED];
                break;
        }

        $promotion->update($columns);
    }

    /**
     * @inheritDoc
     */
    public function createPromotion(int $clientId, array $data): Promotion
    {
        $start = new Carbon($data['from_date']);
        $end = new Carbon($data['to_date']);
        $now = Carbon::now();

        $data['status'] = $start->isBefore($now) ? PromotionStatus::ONGOING : PromotionStatus::SCHEDULED;
        if ($end->isBefore($now)) {
            $data['status'] = PromotionStatus::COMPLETED;
        }
        $data['client_id'] = $clientId;
        $data['rules_serialized'] = serialize($data['rules_serialized']);
        $data['active'] = true;

        return Promotion::create($data);
    }
}
