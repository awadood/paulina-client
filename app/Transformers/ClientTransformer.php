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
            'package_id' => $client->package_id,
            'package_name' => $client->package->name,
            'package_expiry' => (new Carbon($client->package_expiry))->toDateTimeString()
        ];
    }
}
