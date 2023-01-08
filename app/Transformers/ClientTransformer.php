<?php

declare(strict_types=1);

namespace App\Transformers;

use App\Models\Client;
use Carbon\Carbon;
use League\Fractal\TransformerAbstract;

/**
 * Class ClientTransformer
 * @package App\Transformers
 * @author Abdul Wadood
 */
class ClientTransformer extends TransformerAbstract
{
    public function transform(Client $client): array
    {
        return [
            // client_id should not be included because it is managed on server.
            'name' => $client->name,
            'contact_person' => $client->contact_person,
            'contact_number' => $client->contact_number,
            'plan_id' => $client->plan_id,
            'plan_name' => $client->plan->name,
            'plan_expiry' => (new Carbon($client->plan_expiry))->toDateTimeString()
        ];
    }
}
