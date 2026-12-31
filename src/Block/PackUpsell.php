<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CheckoutCartPackUpsell\Block;

use FeWeDev\Base\Json;
use Infrangible\CheckoutCartPackUpsell\Helper\Data;
use Infrangible\CheckoutCartPackUpsell\Model\Pack;
use Magento\Framework\View\Element\Template;
use Magento\Quote\Model\Quote\Item;

/**
 * The hint below a product in the cart.
 */
class PackUpsell extends Template
{
    /**
     * @param Template\Context $context
     * @param Data $packHelper
     * @param Pack $pack
     * @param Json $json
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Template\Context $context,
        protected Data $packHelper,
        protected Pack $pack,
        protected Json $json,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the item of the cart, which the parent block sets.
     *
     * @return Item|null null if the hints are disabled
     */
    public function getItem(): ?Item
    {
        $item = $this->getData('item');

        return $item instanceof Item && $this->packHelper->isEnabled() ? $item : null;
    }

    /**
     * Returns the number of pieces in a pack.
     *
     * @param Item $item
     *
     * @return int
     */
    public function getPackSize(Item $item): int
    {
        return $this->pack->getSize($item);
    }

    /**
     * Returns the number of missing pieces.
     *
     * @param Item $item
     *
     * @return int 0 for no hint
     */
    public function getMissingQuantity(Item $item): int
    {
        return $this->pack->getMissingQuantity($item);
    }

    /**
     * Returns the request that completes the pack, for the script of Magento that sends links as form.
     *
     * @param Item $item
     * @param int $missingQuantity
     *
     * @return string
     */
    public function getPostData(Item $item, int $missingQuantity): string
    {
        return (string)$this->json->encode(
            [
                'action' => $this->getUrl('checkout/cart/updatePost'),
                'data'   => [
                    sprintf('cart[%s][qty]', $item->getId()) => (int)$item->getQty() + $missingQuantity,
                    'update_cart_action'                     => 'update_qty'
                ]
            ]
        );
    }
}
