<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Php74\Rector\Closure\ClosureToArrowFunctionRector;
use Rector\Php81\Rector\Property\ReadOnlyPropertyRector;
use Rector\Php85\Rector\Property\AddOverrideAttributeToOverriddenPropertiesRector;
use Rector\PHPUnit\Set\PHPUnitSetList;
use Rector\Set\ValueObject\SetList;
use Yiisoft\CodeStyle\Rector\Rules\RemoveOverrideAttributeRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->sets([
        // limited by PHP version defined in "rector.php" of the package, or in its "composer.json"
        SetList::PHP_VERSION_BASED_SET,
        SetList::DEAD_CODE,
        SetList::CODE_QUALITY,
        SetList::CODING_STYLE,
        SetList::TYPE_DECLARATION,
        SetList::PRIVATIZATION,
        PHPUnitSetList::PHPUNIT_CODE_QUALITY,
        PHPUnitSetList::PHPUNIT_MOCK_TO_STUB,
    ]);

    $rectorConfig->rules([
        RemoveOverrideAttributeRector::class,
    ]);

    $rectorConfig->skip([
        AddOverrideAttributeToOverriddenPropertiesRector::class,
        ClosureToArrowFunctionRector::class,
        ReadOnlyPropertyRector::class,
    ]);
};
