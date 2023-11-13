<?php

declare(strict_types=1);

namespace App\Repository;

use App\Models\ClientBranch;
use App\Repository\Contracts\IClientRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ClientRepository
 * @package App\Repository
 * @author Abdul Wadood
 */
class ClientRepository extends BaseRepository implements IClientRepository
{
    protected string $model = ClientBranch::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return ClientBranch::with('client')->where('client_id', $clientId)->get();
    }

    /**
     * @inheritDoc
     */
    public function update(int $branchId, array $data): void
    {
        $branch = ClientBranch::findOrFail($branchId);
        $branch->update($data);
    }
}
