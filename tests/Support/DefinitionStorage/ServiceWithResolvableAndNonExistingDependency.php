<?php

declare(strict_types=1);

namespace Yiisoft\Definitions\Tests\Support\DefinitionStorage;

use NonExisting;
use Yiisoft\Definitions\Tests\Support\UnionCar;

final class ServiceWithResolvableAndNonExistingDependency
{
    public function __construct(UnionCar $car, NonExisting $nonExisting) {}
}
