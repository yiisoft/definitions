<?php

declare(strict_types=1);

namespace Yiisoft\Definitions\Tests\Support\DefinitionStorage;

use NonExisting;
use Yiisoft\Definitions\Tests\Support\EngineMarkOne;

final class ServiceWithUnionAndBuiltinType
{
    public function __construct(NonExisting|EngineMarkOne $engine, array $options) {}
}
