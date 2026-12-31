<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutCartPackUpsell\Helper;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;

/**
 * Settings of the hints.
 */
class Data
{
    private const CONFIG_PATH = 'infrangible_checkoutcartpackupsell/general/';

    /**
     * @param Stores $storeHelper
     * @param Variables $variables
     */
    public function __construct(protected Stores $storeHelper, protected Variables $variables)
    {
    }

    /**
     * Tells whether the hints are shown.
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->storeHelper->getStoreConfigFlag(self::CONFIG_PATH . 'enabled');
    }

    /**
     * Returns the code of the attribute with the pack size.
     *
     * @return string an empty string without attribute
     */
    public function getAttributeCode(): string
    {
        return $this->variables->stringValueOrDefault(
            $this->storeHelper->getStoreConfig(self::CONFIG_PATH . 'attribute_code', '')
        );
    }

    /**
     * Returns the pack size of products without their own.
     *
     * @return mixed
     */
    public function getDefaultPackSize(): mixed
    {
        return $this->storeHelper->getStoreConfig(self::CONFIG_PATH . 'pack_size', '');
    }
}
