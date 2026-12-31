<?php

declare(strict_types=1);

namespace Yiisoft\Definitions\Tests\Support\DefinitionStorage;

use Yiisoft\Definitions\Tests\Support\UnionCar;

final class ServiceWithResolvableAndBuiltinType
{
    public function __construct(UnionCar $car, array $options) {}
}
