# Yii Code Style Change Log

## 1.2.1 under development

- New #18: Add PHP version, dead code, code quality, coding style, type declaration, privatization, PHPUnit code quality
  and PHPUnit mock to stub sets to `SetList::YII_CORE` (@TomasVotruba)

## 1.2.0 January 01, 2027

- New #17: Add `AddArrowFunctionReturnTypeRector`, `ClosureReturnTypeRector`, and `RemoveUselessParamTagRector` to
  `SetList::YII_CORE` (@vjik)
- Enh #17: Raise minimum `rector/rector` version to `^2.9.8` (@vjik)

## 1.1.1 December 24, 2026

- Chg #15: Remove `NullToStrictStringFuncCallArgRector` from `SetList::YII_CORE` skip list since it is never
  registered by Rector (@vjik)
- Chg #16: Replace Psalm with PHPStan (@vjik)
- Chg #16: Change PHP constraint to `^7.4 || 8.0 - 8.6` (@vjik)
- Enh #16: Raise minimum `rector/rector` version to `^2.9.7` (@vjik)

## 1.1.0 July 27, 2026

- New #11: Add `RemoveOverrideAttributeRector` Rector rule (@vjik)
- New #11: Add `SetList::YII_CORE` Rector set (@vjik)
- New #4: Add the `no_empty_statement` rule to `@Yiisoft/Core` (@mspirkov)

## 1.0.0 January 23, 2026

- Initial release.
