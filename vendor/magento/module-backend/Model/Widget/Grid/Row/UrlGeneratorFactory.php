<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Magento\Backend\Model\Widget\Grid\Row;

/**
 * Grid row url generator factory
 *
 * @api
 * @since 100.0.2
 */
class UrlGeneratorFactory
{
    /**
     * @var \Magento\Framework\ObjectManagerInterface
     */
    protected $_objectManager;

    /**
     * @param \Magento\Framework\ObjectManagerInterface $objectManager
     */
    public function __construct(\Magento\Framework\ObjectManagerInterface $objectManager)
    {
        $this->_objectManager = $objectManager;
    }

    /**
     * Create new url generator instance
     *
     * @param string $generatorClassName
     * @param array $arguments
     * @return \Magento\Backend\Model\Widget\Grid\Row\UrlGenerator
     * @throws \InvalidArgumentException
     */
    public function createUrlGenerator($generatorClassName, array $arguments = [])
    {
        // Validate the type BEFORE instantiation.
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (APSB26-146 / VULN-39341, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/86, remove >= 2.4.7-p11)
        if (!is_a($generatorClassName, \Magento\Backend\Model\Widget\Grid\Row\GeneratorInterface::class, true)) {
            throw new \InvalidArgumentException('Passed wrong parameters');
        }

        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (APSB26-146 / VULN-39341, mtime 2026-09-30, https://github.com/smokeday-com/m/issues/86, remove >= 2.4.7-p11)
        return $this->_objectManager->create($generatorClassName, $arguments);
    }
}
