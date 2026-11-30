Image Click Spots
===============================================

Just add the extension to any DataObject.

```yml

MyDataObject:
  extensions:
    - Sunnysideup\ImageClickSpots\Extension\ImageClickSpotsExtension
```

## Outstanding issues (Silverstripe 6 review)
- src/Model/DataPoint.php, composer.json: `jonom/silverstripe-image-coord` (only supports framework ^4, namespace is `JonoM\ImageCoord`, not the imported `Jonom\SilverStripeImageCoord`) is not SS6 compatible, so `ImageCoordField` does not exist; CMS fields break - major.
- src/Model/DataPoint.php: polymorphic `has_one Parent` with has_many `DataObject.Parent` reverse should be verified - minor.
- _config/config.yml: no extension is applied by default; must be attached in project config - minor.
