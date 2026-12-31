<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutCartPackUpsell\Plugin\Quote\Model\Quote;

use Infrangible\CheckoutCartPackUpsell\Helper\Data;

/**
 * Loads the pack size with the products in the cart.
 */
class Config
{
    /**
     * @param Data $packHelper
     */
    public function __construct(protected Data $packHelper)
    {
    }

    /**
     * Adds the attribute with the pack size.
     *
     * @param \Magento\Quote\Model\Quote\Config $subject
     * @param array $result
     *
     * @phpstan-param array<int|string, string> $result
     *
     * @return array
     * @phpstan-return array<int|string, string>
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetProductAttributes(\Magento\Quote\Model\Quote\Config $subject, array $result): array
    {
        $attributeCode = $this->packHelper->isEnabled() ? $this->packHelper->getAttributeCode() : '';

        return $attributeCode === '' ? $result : array_unique([...array_values($result), $attributeCode]);
    }
}
