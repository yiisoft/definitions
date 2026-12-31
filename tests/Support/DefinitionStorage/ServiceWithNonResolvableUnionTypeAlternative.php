<?php

declare(strict_types=1);

namespace Yiisoft\Definitions\Tests\Support\DefinitionStorage;

use NonExisting;

final class ServiceWithNonResolvableUnionTypeAlternative
{
    public function __construct(NonExisting|ServiceWithResolvableAndBuiltinType $service) {}
}
