<?php

declare(strict_types=1);

use Paulina\Promotion\Util\OperatorBelongsTo;
use Paulina\Promotion\Util\OperatorDoesNotBelongTo;
use Paulina\Promotion\Util\OperatorIs;
use Paulina\Promotion\Util\OperatorIsNot;
use Paulina\Promotion\Util\OperatorIsNotOneOf;
use Paulina\Promotion\Util\OperatorIsOneOf;

return [

    'operators' => [

        OperatorIs::getName() => OperatorIs::class,
        OperatorIsNot::getName() => OperatorIsNot::class,
        OperatorIsOneOf::getName() => OperatorIsOneOf::class,
        OperatorIsNotOneOf::getName() => OperatorIsNotOneOf::class,
        OperatorBelongsTo::getName() => OperatorBelongsTo::class,
        OperatorDoesNotBelongTo::getName() => OperatorDoesNotBelongTo::class,

    ],
];
