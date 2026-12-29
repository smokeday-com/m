<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Magento\Quote\Model\GuestCart;

use Magento\Quote\Api\GuestBillingAddressManagementInterface;
use Magento\Quote\Api\BillingAddressManagementInterface;
use Magento\Quote\Model\QuoteIdMask;
use Magento\Quote\Model\QuoteIdMaskFactory;
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
use Magento\Quote\Model\GuestCart\GetGuestCart;
use Magento\Framework\App\ObjectManager;

/**
 * Billing address management service for guest carts.
 */
class GuestBillingAddressManagement implements GuestBillingAddressManagementInterface
{
    /**
     * @var QuoteIdMaskFactory
     */
    private $quoteIdMaskFactory;

    /**
     * @var BillingAddressManagementInterface
     */
    private $billingAddressManagement;

    /**
     * @var GetGuestCart|null
     */
    # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
    private $getGuestCart;

    /**
     * Constructs a quote billing address service object.
     *
     * @param BillingAddressManagementInterface $billingAddressManagement
     * @param QuoteIdMaskFactory $quoteIdMaskFactory
     * @param GetGuestCart|null $getGuestCart
     */
    public function __construct(
        BillingAddressManagementInterface $billingAddressManagement,
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
        QuoteIdMaskFactory $quoteIdMaskFactory,
        ?GetGuestCart $getGuestCart = null
    ) {
        $this->quoteIdMaskFactory = $quoteIdMaskFactory;
        $this->billingAddressManagement = $billingAddressManagement;
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
        $this->getGuestCart = $getGuestCart ?? ObjectManager::getInstance()->get(GetGuestCart::class);
    }

    /**
     * @inheritDoc
     */
    public function assign($cartId, \Magento\Quote\Api\Data\AddressInterface $address, $useForShipping = false)
    {
        /** @var $quoteIdMask QuoteIdMask */
        $quoteIdMask = $this->quoteIdMaskFactory->create()->load($cartId, 'masked_id');
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
        $this->getGuestCart->execute($cartId, (int) $quoteIdMask->getQuoteId());
        return (int)$this->billingAddressManagement->assign($quoteIdMask->getQuoteId(), $address, $useForShipping);
    }

    /**
     * @inheritDoc
     */
    public function get($cartId)
    {
        /** @var $quoteIdMask QuoteIdMask */
        $quoteIdMask = $this->quoteIdMaskFactory->create()->load($cartId, 'masked_id');
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
        $this->getGuestCart->execute($cartId, (int) $quoteIdMask->getQuoteId());
        return $this->billingAddressManagement->get($quoteIdMask->getQuoteId());
    }
}
