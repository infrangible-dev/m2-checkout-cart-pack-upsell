<?php /** @noinspection PhpDeprecationInspection only the deprecated stock state checks the quantity of cart items */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutCartPackUpsell\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CheckoutCartPackUpsell\Helper\Data;
use Infrangible\CheckoutCartPackUpsell\Model\Pack;
use Magento\Catalog\Model\Product;
use Magento\CatalogInventory\Api\StockStateInterface;
use Magento\Framework\DataObject;
use Magento\Quote\Model\Quote\Item;
use Magento\Store\Model\Store;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests calculating the missing pieces.
 */
class PackTest extends TestCase
{
    /**
     * Returns the missing pieces for the next complete pack.
     *
     * @param string|null $packSize
     * @param float $quantity
     * @param bool $isAvailable
     * @param int $expected
     *
     * @dataProvider getItems
     * @return void
     */
    #[DataProvider('getItems')]
    public function testMissingQuantity(?string $packSize, float $quantity, bool $isAvailable, int $expected): void
    {
        $packHelper = $this->createStub(Data::class);
        $packHelper->method('getAttributeCode')->willReturn('pack_size');
        $packHelper->method('getDefaultPackSize')->willReturn('10');

        // Magento returns an object, although the interface names a number
        $stockState = $this->createStub(StockStateInterface::class);
        $stockState->method('checkQuoteItemQty')->willReturn(new DataObject(['has_error' => ! $isAvailable]));

        $product = $this->createStub(Product::class);
        $product->method('getId')->willReturn('1');
        $product->method('getData')->willReturn($packSize);

        $store = $this->createStub(Store::class);
        $store->method('getWebsiteId')->willReturn('1');

        $item = $this->createStub(Item::class);
        $item->method('getProduct')->willReturn($product);
        $item->method('getQty')->willReturn($quantity);
        $item->method('getOptionByCode')->willReturn(null);
        $item->method('getStore')->willReturn($store);

        $this->assertSame($expected, (new Pack($packHelper, $stockState, new Variables()))->getMissingQuantity($item));
    }

    /**
     * Magento cannot check the stock of a bundle, so its products are checked with their quantities.
     *
     * @return void
     */
    public function testBundle(): void
    {
        $this->assertSame(2, $this->getMissingBundles(18));
        $this->assertSame(0, $this->getMissingBundles(17));
    }

    /**
     * Returns the missing bundles for a pack of six. The cart contains four bundles with three pieces of a product.
     *
     * @param int $stock
     *
     * @return int
     */
    private function getMissingBundles(int $stock): int
    {
        $packHelper = $this->createStub(Data::class);
        $packHelper->method('getAttributeCode')->willReturn('');
        $packHelper->method('getDefaultPackSize')->willReturn('6');

        $stockState = $this->createStub(StockStateInterface::class);
        $stockState->method('checkQuoteItemQty')->willReturnCallback(
            static fn (int $productId, float $quantity): DataObject => new DataObject(
                ['has_error' => $productId !== 2 || $quantity > $stock]
            )
        );

        $bundle = $this->createStub(Product::class);
        $bundle->method('getId')->willReturn('1');
        $bundle->method('getTypeId')->willReturn('bundle');

        $product = $this->createStub(Product::class);
        $product->method('getId')->willReturn('2');

        $child = $this->createStub(Item::class);
        $child->method('getProduct')->willReturn($product);
        $child->method('getQty')->willReturn(3.0);

        $store = $this->createStub(Store::class);
        $store->method('getWebsiteId')->willReturn('1');

        $item = $this->createStub(Item::class);
        $item->method('getProduct')->willReturn($bundle);
        $item->method('getQty')->willReturn(4.0);
        $item->method('getChildren')->willReturn([$child]);
        $item->method('getStore')->willReturn($store);

        return (new Pack($packHelper, $stockState, new Variables()))->getMissingQuantity($item);
    }

    /**
     * Returns the pack size, the quantity, the availability and the expected missing pieces.
     *
     * @return array<string, array{string|null, float, bool, int}>
     */
    public static function getItems(): array
    {
        return [
            'incomplete pack'      => ['6', 4.0, true, 2],
            'second pack'          => ['6', 7.0, true, 5],
            'complete pack'        => ['6', 12.0, true, 0],
            'decimals of database' => ['6.0000', 5.0, true, 1],
            'default size'         => [null, 9.0, true, 1],
            'single pieces'        => ['1', 9.0, true, 0],
            'decimal quantity'     => ['6', 1.5, true, 0],
            'not in stock'         => ['6', 4.0, false, 0]
        ];
    }
}
