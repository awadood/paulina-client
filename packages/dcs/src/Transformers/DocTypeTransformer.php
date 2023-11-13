<?php

declare(strict_types=1);

namespace Paulina\Dcs\Transformers;

use App\Models\DocumentType;
use League\Fractal\TransformerAbstract;

/**
 * Class DocTypeTransformer
 * @package Paulina\Dcs\Transformers
 * @author Abdul Wadood
 */
class DocTypeTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\DocumentType $documentType
     * @return array
     */
    public function transform(DocumentType $documentType): array
    {
        return [
            'id' => $documentType->id,
            'title' => $documentType->title,
            'active' => $documentType->active,
        ];
    }
}
