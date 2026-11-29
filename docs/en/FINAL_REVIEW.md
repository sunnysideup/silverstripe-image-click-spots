## Fixed
- src/Model/DataPoint.php: namespace typo `Modeel` -> `Model`; added missing `use` for DataObject and ImageCoordField.
- src/Extension/ImageClickSpotsExtension.php: `use` statements were before namespace and missing; now extends `SilverStripe\Core\Extension` (SS6, `DataExtension` removed), `getCMSFields` -> `updateCMSFields`, `DataPoints::class` -> `DataPoint::class`, added missing imports.

## ⚠️ Upgrade work still to do
- composer.json / src/Model/DataPoint.php: `jonom/silverstripe-image-coord` has no SS6-compatible release; `ImageCoordField` (namespace guessed) won't work until a compatible package or replacement is in place.
- src/Model/DataPoint.php: `has_one Parent => DataObject::class` should be a polymorphic relation (`['class' => DataObject::class, 'multirelational' => ...]`/`DataObject::class` plus has_many reverse); verify the has_many `.Parent` works.
- _config/config.yml: no extension is applied; the extension must be attached to a class (e.g. via project config).
