<?php
declare(strict_types=1);

namespace App\Transformers;

use App\Models\Package;
use Carbon\Carbon;
use League\Fractal\TransformerAbstract;

/**
 * Class PackageTransformer
 * @package App\Transformers
 * @author Abdul Wadood
 */
class PackageTransformer extends TransformerAbstract
{
    //TODO I will need to have another table for history of client packages.
    public function transform(Package $package): array
    {
        return [
            'id' => $package->id,
            'name' => $package->name,
            'expiry' => (new Carbon($package->package_expiry))->toTimeString(),
        ];
    }
}
