# Infrangible Checkout Cart Pack Upsell

Shows in the cart how many pieces are missing to complete a pack: "Add 2 more to complete a pack of 6." A click on the
link changes the quantity. This suits everything that is packed in fixed units, for example wine in boxes of six or
screws in packs of a hundred.

## How it works

- The pack size comes from a product attribute with a number, or from a fixed number for all products. The attribute has
  priority, so single products can have another size, or 1 for no hint.
- The hint appears below the product in the cart, if its quantity is not a multiple of the pack size.
- Variants of configurable products can have their own pack size. Without one, the size of the configurable product
  counts.
- If the stock is not sufficient for the complete pack, there is no hint.
- Each item of the cart counts on its own. Different products are not added up to a pack.
- Quantities with decimals get no hint.

## Configuration

Stores > Configuration > Infrangible Solutions > Pack Upsell, per store view. The module is disabled by default.

| Setting             | Meaning                                               |
|---------------------|-------------------------------------------------------|
| Enabled             | Shows the hints                                       |
| Pack Size Attribute | Product attribute with the number of pieces in a pack |
| Default Pack Size   | For products without a value, empty for no hint       |

The hint has the CSS class `cart-pack-upsell`. It is made for Luma and themes based on it.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

For the Hyvä theme:
[Infrangible Checkout Cart Pack Upsell Hyvä](https://www.infrangible.dev/modules/checkout-cart-pack-upsell-hyva).

## Installation

```bash
composer require infrangible/m2-checkout-cart-pack-upsell
bin/magento module:enable Infrangible_CheckoutCartPackUpsell
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Checkout Cart Pack Upsell is licensed under the MIT License - see the LICENSE file for details.
