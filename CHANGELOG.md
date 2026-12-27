# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-foundation` 3.0 and `infrangible/m2-core` 5.0.
- A store view only keeps its own setting if it differs from the default one; with the same setting, it follows later
  changes of the default. Version 1 stored a copy for every option when a product was saved in a store view. These
  copies stay until the product is saved in the store view again.
- Options are loaded with the disabled ones if no store view is given, for example with `/rest/all/V1/products`.
- The class `Infrangible\CatalogProductOptionStore\Plugin\Catalog\Model\Product\Option\Repository` is removed.

### Fixed

- Duplicated products lost the settings of their options.
- Disabled options could not be read or changed with the REST API.
- Saving an option without the setting in the admin, for example by another module, caused a database error.
- Loading options in scripts that do not set an area caused an error.
- In shops with a table prefix, the module used the name of its table without the prefix.
- `composer.json` did not require `fewedev/base`, `infrangible/m2-core` and the used Magento modules.

### Changed

- The table is declared in `db_schema.xml` and allows one setting per option and store view. The settings are kept.

### Added

- Translations into 24 languages and regions.
- Unit tests.
