<?php

declare(strict_types=1);

namespace Paulina\Booking\Transformers;

use League\Fractal\TransformerAbstract;

/**
 * Class TaxesTransformer
 * @package Paulina\Booking\Transformers
 * @author Abdul Wadood
 */
class TaxesTransformer extends TransformerAbstract
{
    /**
     * @param $taxes
     * @return array
     */
    //TODO there are so many things to decided about it.
    public function transform($taxes): ?array
    {
        return null;
    }
}
