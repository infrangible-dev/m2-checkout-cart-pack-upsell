<?php /** @noinspection PhpDeprecationInspection only the deprecated stock state checks the quantity of cart items */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutCartPackUpsell\Model;

use FeWeDev\Base\Variables;
use Infrangible\CheckoutCartPackUpsell\Helper\Data;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Type;
use Magento\CatalogInventory\Api\StockStateInterface;
use Magento\Framework\DataObject;
use Magento\Quote\Model\Quote\Item;
use Magento\Quote\Model\Quote\Item\Option;

/**
 * Calculates the pieces that are missing to complete a pack.
 */
class Pack
{
    /**
     * @param Data $packHelper
     * @param StockStateInterface $stockState
     * @param Variables $variables
     */
    public function __construct(
        protected Data $packHelper,
        protected StockStateInterface $stockState,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the pack size of an item.
     *
     * @param Item $item
     *
     * @return int 0 without pack size
     */
    public function getSize(Item $item): int
    {
        $attributeCode = $this->packHelper->getAttributeCode();

        if ($attributeCode !== '') {
            foreach ([$this->getStockProduct($item), $item->getProduct()] as $product) {
                $size = $this->getNumber($product->getData($attributeCode));

                if ($size > 0) {
                    return $size;
                }
            }
        }

        return $this->getNumber($this->packHelper->getDefaultPackSize());
    }

    /**
     * Returns the number of missing pieces of an item.
     *
     * @param Item $item
     *
     * @return int 0 if the pack is complete or cannot be completed
     */
    public function getMissingQuantity(Item $item): int
    {
        $size = $this->getSize($item);
        $quantity = (float)$item->getQty();

        if ($size < 2 || floor($quantity) !== $quantity || (int)$quantity % $size === 0) {
            return 0;
        }

        $missingQuantity = $size - (int)$quantity % $size;

        return $this->isAvailable($item, $quantity + $missingQuantity) ? $missingQuantity : 0;
    }

    /**
     * Tells whether the stock is sufficient for the new quantity. The stock of a bundle is the one of its products.
     *
     * @param Item $item
     * @param float $quantity
     *
     * @return bool
     */
    private function isAvailable(Item $item, float $quantity): bool
    {
        $websiteId = $this->variables->intValue($item->getStore()->getWebsiteId());

        if ($item->getProduct()->getTypeId() !== Type::TYPE_BUNDLE) {
            return $this->isProductAvailable($this->getStockProduct($item), $quantity, $websiteId);
        }

        foreach ($item->getChildren() as $child) {
            if (! $this->isProductAvailable($child->getProduct(), $quantity * (float)$child->getQty(), $websiteId)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Tells whether the stock of a product is sufficient.
     *
     * @param Product $product
     * @param float $quantity
     * @param int $websiteId
     *
     * @return bool
     */
    private function isProductAvailable(Product $product, float $quantity, int $websiteId): bool
    {
        return ! $this->hasError(
            $this->stockState->checkQuoteItemQty(
                $this->variables->intValue($product->getId()),
                $quantity,
                $quantity,
                $quantity,
                $websiteId
            )
        );
    }

    /**
     * Tells whether the check of the stock found an error.
     *
     * The interface of Magento names a number as result, but it is an object.
     *
     * @param mixed $result
     *
     * @return bool
     */
    private function hasError(mixed $result): bool
    {
        return $result instanceof DataObject && $result->getData('has_error');
    }

    /**
     * Returns the product with the stock: the variant of a configurable product, or the product itself.
     *
     * @param Item $item
     *
     * @return Product
     */
    private function getStockProduct(Item $item): Product
    {
        $option = $item->getOptionByCode('simple_product');
        $variant = $option instanceof Option ? $option->getProduct() : null;

        return $variant instanceof Product ? $variant : $item->getProduct();
    }

    /**
     * Returns a value as positive number.
     *
     * @param mixed $value
     *
     * @return int 0 without valid number
     */
    private function getNumber(mixed $value): int
    {
        return is_numeric($value) && (int)$value > 0 ? (int)$value : 0;
    }
}
