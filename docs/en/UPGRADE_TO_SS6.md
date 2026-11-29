# Upgrade to Silverstripe CMS 6

## Requirements

- ⚠️ **BREAKING CHANGE:** Require `silverstripe/framework: ^6.0`. Support for `^4.0 || ^5.0` is dropped.
- ⚠️ **BREAKING CHANGE:** `jonom/silverstripe-image-coord` is no longer in `require`. It has no stable Silverstripe 6 compatible release, so it is now listed under `suggest` only.

**🚨 CRITICAL REVIEW REQUIRED: `jonom/silverstripe-image-coord` is not installed by this module any more, yet `DataPoint` still imports `Jonom\SilverStripeImageCoord\ImageCoordField`. This namespace is a guess and is not verified. The module will fail wherever `ImageCoordField` is used until you install a compatible release of the package (`composer require jonom/silverstripe-image-coord:*` once available) or replace the field with your own implementation.**

## Namespace and class changes

- ⚠️ **BREAKING CHANGE:** The `DataPoint` namespace typo is fixed: `Sunnysideup\ImageClickSpots\Modeel\DataPoint` is now `Sunnysideup\ImageClickSpots\Model\DataPoint`.
  - Update every reference to the old FQCN (code, YAML config, `has_one`/`has_many` definitions, templates).
  - Update the `ClassName` values stored in the database (and any versioned or polymorphic `*Class` columns) from the old FQCN to the new one.

**🚨 CRITICAL REVIEW REQUIRED: The default table name is derived from the namespace, so the `DataPoint` table name changes with the rename. Existing data will not be picked up automatically. Rename the table (or set `private static $table_name`) and migrate existing rows before running `dev/build`, or you will lose data points.**

## Extension API changes

`Sunnysideup\ImageClickSpots\Extension\ImageClickSpotsExtension`:

- ⚠️ **BREAKING CHANGE:** It now extends `SilverStripe\Core\Extension` instead of `DataExtension`, which no longer exists in Silverstripe 6. Any subclass of it needs the same change.
- ⚠️ **BREAKING CHANGE:** `getCMSFields()` is replaced by `updateCMSFields(FieldList $fields)`. Do not call the old method; it no longer exists.
- Inside the extension, use `$this->getOwner()` instead of `$this` to reach the extended object.
- The `DataPoints` `has_many` was pointing to a non-existent class (`DataPoints::class`). It now points to `DataPoint::class . '.Parent'`.
- The `use` statements were placed before the namespace declaration and some were missing. They are now correct. This was invalid PHP before.

## Configuration

**🚨 CRITICAL REVIEW REQUIRED: `_config/config.yml` does not apply the extension to any class. Attach `ImageClickSpotsExtension` to the class(es) that need click spots in your project config, otherwise no `DataPointImage` field, `DataPoints` relation or CMS tab will appear.**

## Relations

**🚨 CRITICAL REVIEW REQUIRED: `DataPoint` has `has_one Parent => DataObject::class`. In Silverstripe 6 this needs to be a proper polymorphic relation. Update the definition (use `DataObject::class` as a polymorphic `has_one`, and check the reverse `has_many` `.Parent` resolves) and verify that data points save and load against their parent in the CMS. This was left unresolved in the upgrade.**

## Housekeeping

- `docs/en/FINAL_REVIEW.md` was added by the upgrade tooling. It repeats the open items above. Delete it once they are resolved.
