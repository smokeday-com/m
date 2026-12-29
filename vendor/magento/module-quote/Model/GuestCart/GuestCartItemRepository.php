<?php
/**
 *
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Magento\Quote\Model\GuestCart;

use Magento\Quote\Api\Data\CartItemInterface;
use Magento\Quote\Api\CartItemRepositoryInterface;
use Magento\Quote\Model\QuoteIdMask;
use Magento\Quote\Model\QuoteIdMaskFactory;
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
use Magento\Quote\Model\GuestCart\GetGuestCart;
use Magento\Framework\App\ObjectManager;

/**
 * Cart Item repository class for guest carts.
 */
class GuestCartItemRepository implements \Magento\Quote\Api\GuestCartItemRepositoryInterface
{
    /**
     * @var CartItemRepositoryInterface
     */
    protected $repository;

    /**
     * @var QuoteIdMaskFactory
     */
    protected $quoteIdMaskFactory;

    /**
     * @var GetGuestCart|null
     */
    # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
    private $getGuestCart;

    /**
     * Constructs a read service object.
     *
     * @param CartItemRepositoryInterface $repository
     * @param QuoteIdMaskFactory $quoteIdMaskFactory
     * @param GetGuestCart|null $getGuestCart
     */
    public function __construct(
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
        CartItemRepositoryInterface $repository,
        QuoteIdMaskFactory $quoteIdMaskFactory,
        ?GetGuestCart $getGuestCart = null
    ) {
        $this->quoteIdMaskFactory = $quoteIdMaskFactory;
        $this->repository = $repository;
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
        $this->getGuestCart = $getGuestCart ?? ObjectManager::getInstance()->get(GetGuestCart::class);
    }

    /**
     * @inheritDoc
     */
    public function getList($cartId)
    {
        /** @var $quoteIdMask QuoteIdMask */
        $quoteIdMask = $this->quoteIdMaskFactory->create()->load($cartId, 'masked_id');
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
        $this->getGuestCart->execute($cartId, (int) $quoteIdMask->getQuoteId());
        $cartItemList = $this->repository->getList($quoteIdMask->getQuoteId());
        /** @var $item CartItemInterface */
        foreach ($cartItemList as $item) {
            $item->setQuoteId($quoteIdMask->getMaskedId());
        }
        return $cartItemList;
    }

    /**
     * @inheritDoc
     */
    # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
    public function save(CartItemInterface $cartItem)
    {
        /** @var $quoteIdMask QuoteIdMask */
        $quoteIdMask = $this->quoteIdMaskFactory->create()->load($cartItem->getQuoteId(), 'masked_id');
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
        $this->getGuestCart->execute($cartItem->getQuoteId(), (int) $quoteIdMask->getQuoteId());
        $cartItem->setQuoteId($quoteIdMask->getQuoteId());
        return $this->repository->save($cartItem);
    }

    /**
     * @inheritdoc
     */
    public function deleteById($cartId, $itemId)
    {
        /** @var $quoteIdMask QuoteIdMask */
        $quoteIdMask = $this->quoteIdMaskFactory->create()->load($cartId, 'masked_id');
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Adobe security hotfix, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/88, remove >= 2.4.7-p11)
        $this->getGuestCart->execute($cartId, (int) $quoteIdMask->getQuoteId());
        return $this->repository->deleteById($quoteIdMask->getQuoteId(), $itemId);
    }
}
