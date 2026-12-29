<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Magento\Framework\View\Element;

# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (APSB26-146 / VULN-39341, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/86, remove >= 2.4.7-p11)
use Magento\Framework\ObjectManager\ConfigInterface;
use Magento\Framework\ObjectManagerInterface;

/**
 * Creates Blocks
 *
 * @api
 * @since 100.0.2
 */
class BlockFactory
{
    /**
     * @var ObjectManagerInterface
     */
    protected $objectManager;

    /**
     * @var ConfigInterface
     */
    # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (APSB26-146 / VULN-39341, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/86, remove >= 2.4.7-p11)
    private $objectManagerConfig;

    /**
     * Constructor
     *
     * @param ObjectManagerInterface $objectManager
     * @param ConfigInterface|null $objectManagerConfig
     */
    public function __construct(
        ObjectManagerInterface $objectManager,
        ?ConfigInterface $objectManagerConfig = null
    ) {
        $this->objectManager = $objectManager;
        $this->objectManagerConfig = $objectManagerConfig ?:
            \Magento\Framework\App\ObjectManager::getInstance()->get(ConfigInterface::class);
    }

    /**
     * Create block
     *
     * @param string $blockName
     * @param array $arguments
     * @return \Magento\Framework\View\Element\BlockInterface
     * @throws \LogicException
     */
    public function createBlock($blockName, array $arguments = [])
    {
        $blockName = ltrim($blockName, '\\');
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (APSB26-146 / VULN-39341, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/86, remove >= 2.4.7-p11)
        $resolvedType = $this->objectManagerConfig->getInstanceType(
            $this->objectManagerConfig->getPreference($blockName)
        );
        if (!is_a($resolvedType, BlockInterface::class, true)) {
            throw new \LogicException($blockName . ' does not implement BlockInterface');
        }
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (APSB26-146 / VULN-39341, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/86, remove >= 2.4.7-p11)
        $block = $this->objectManager->create($blockName, $arguments);
        if ($block instanceof Template) {
            $block->setTemplateContext($block);
        }
        return $block;
    }
}
