<?php

declare(strict_types=1);

namespace Yiisoft\Definitions\Tests\Support\DefinitionStorage;

use Yiisoft\Definitions\Tests\Support\EngineInterface;

final class ServiceWithInterfaceAndBuiltinType
{
    public function __construct(EngineInterface $engine, array $options) {}
}
