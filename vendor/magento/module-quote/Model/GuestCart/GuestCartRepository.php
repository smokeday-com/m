<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Magento\Quote\Model\GuestCart;

use Magento\Quote\Api\GuestCartRepositoryInterface;
use Magento\Quote\Model\QuoteIdMask;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\QuoteIdMaskFactory;
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
use Magento\Quote\Model\GuestCart\GetGuestCart;
use Magento\Framework\App\ObjectManager;

/**
 * Cart Repository class for guest carts.
 */
class GuestCartRepository implements GuestCartRepositoryInterface
{
    /**
     * @var QuoteIdMaskFactory
     */
    protected $quoteIdMaskFactory;

    /**
     * @var CartRepositoryInterface
     */
    protected $quoteRepository;

    /**
     * @var GetGuestCart|null
     */
    # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
    private $getGuestCart;

    /**
     * Initialize dependencies.
     *
     * @param CartRepositoryInterface $quoteRepository
     * @param QuoteIdMaskFactory $quoteIdMaskFactory
     * @param GetGuestCart|null $getGuestCart
     */
    public function __construct(
        CartRepositoryInterface $quoteRepository,
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
        QuoteIdMaskFactory $quoteIdMaskFactory,
        ?GetGuestCart $getGuestCart = null
    ) {
        $this->quoteIdMaskFactory = $quoteIdMaskFactory;
        $this->quoteRepository = $quoteRepository;
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
        $this->getGuestCart = $getGuestCart ?? ObjectManager::getInstance()->get(GetGuestCart::class);
    }

    /**
     * @inheritDoc
     */
    public function get($cartId)
    {
        /** @var $quoteIdMask QuoteIdMask */
        $quoteIdMask = $this->quoteIdMaskFactory->create()->load($cartId, 'masked_id');
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
        $quote = $this->quoteRepository->get($quoteIdMask->getQuoteId());
        $this->getGuestCart->checkIsGuestCart((int)$quote->getCustomerId(), $cartId);
        return $quote;
    }
}
