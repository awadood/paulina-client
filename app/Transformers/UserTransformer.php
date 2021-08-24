<?php
declare(strict_types=1);

namespace App\Transformers;

use App\Models\User;
use League\Fractal\TransformerAbstract;

/**
 * Class UserTransformer
 * @package App\Transformers
 * @author Abdul Wadood
 */
class UserTransformer extends TransformerAbstract
{
    public function transform(User $user): array
    {
        return [];
    }
}
