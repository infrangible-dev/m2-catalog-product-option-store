# Infrangible Catalog Product Option Store

Adds a checkbox "Enabled" to the customizable options of products, which can be set per store view. Disabled options
are not offered in the store view.

## Configuration

Open a product in the admin, choose the store view and change **Enabled** in the section Customizable Options.

- Without a store view ("All Store Views"), the checkbox sets the default for all store views.
- A store view with the same setting as the default has no setting of its own and follows later changes of the default.
- New options are enabled.

## Behavior

- Disabled options are left out on the product page, in GraphQL and in the cart. They are not required there, even if
  they are required options.
- Without any enabled option, the product page shows no block of options.
- The admin shows all options, also when creating orders.
- Duplicated products keep the settings.

## REST API

- `/rest/<store view>/V1/products/...` returns the enabled options of the store view.
- `/rest/all/V1/products/...` returns all options. Use it to maintain products.

The setting itself can only be changed in the admin.

## Hyvä

The module works with Luma and with the Hyvä theme; no companion module is needed.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-product-option-store
bin/magento module:enable Infrangible_CatalogProductOptionStore
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Catalog Product Option Store is licensed under the MIT License - see the LICENSE file for details.
