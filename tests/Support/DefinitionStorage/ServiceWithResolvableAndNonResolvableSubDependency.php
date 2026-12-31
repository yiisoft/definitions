<?php

declare(strict_types=1);

namespace Yiisoft\Definitions\Tests\Support\DefinitionStorage;

use Yiisoft\Definitions\Tests\Support\UnionCar;

final class ServiceWithResolvableAndNonResolvableSubDependency
{
    public function __construct(UnionCar $car, ServiceWithResolvableAndBuiltinType $service) {}
}
