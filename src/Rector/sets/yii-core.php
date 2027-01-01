<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector;
use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\ClassMethod\RemoveUselessParamTagRector;
use Rector\Php74\Rector\Closure\ClosureToArrowFunctionRector;
use Rector\Php81\Rector\Property\ReadOnlyPropertyRector;
use Rector\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector;
use Rector\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector;
use Yiisoft\CodeStyle\Rector\Rules\RemoveOverrideAttributeRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rules([
        AddArrowFunctionReturnTypeRector::class,
        ClosureReturnTypeRector::class,
        InlineConstructorDefaultToPropertyRector::class,
        RemoveOverrideAttributeRector::class,
        RemoveUselessParamTagRector::class,
    ]);

    $rectorConfig->skip([
        ClosureToArrowFunctionRector::class,
        ReadOnlyPropertyRector::class,
    ]);
};
