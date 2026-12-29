<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Magento\Csp\Plugin;

use Magento\Deploy\Service\DeployStaticContent;
use Magento\Csp\Model\SubresourceIntegrityCollector;
use Magento\Csp\Model\SubresourceIntegrityRepositoryPool;
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)

/**
 * Plugin that stores generated integrity hashes for all assets.
 */
class StoreAssetIntegrityHashes
{
    /**
     * @var SubresourceIntegrityCollector
     */
    private SubresourceIntegrityCollector $integrityCollector;

    /**
     * @var SubresourceIntegrityRepositoryPool
     */
    private SubresourceIntegrityRepositoryPool $integrityRepositoryPool;
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)

    /**
     * @param SubresourceIntegrityCollector $integrityCollector
     * @param SubresourceIntegrityRepositoryPool $integrityRepositoryPool
     */
    public function __construct(
        SubresourceIntegrityCollector $integrityCollector,
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
        SubresourceIntegrityRepositoryPool $integrityRepositoryPool
    ) {
        $this->integrityCollector = $integrityCollector;
        $this->integrityRepositoryPool = $integrityRepositoryPool;
    # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
    }

    /**
     * Stores generated integrity hashes after static content deploy
     *
     * @param DeployStaticContent $subject
     * @param mixed $result
     * @param array $options
     *
     * @return void
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterDeploy(
        DeployStaticContent $subject,
        mixed $result,
        array $options
    ): void {
        $bunches = [];

        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
        foreach ($this->integrityCollector->release() as $integrity) {
            $area = explode("/", $integrity->getPath())[0];

            $bunches[$area][] = $integrity;
        }

        foreach ($bunches as $area => $bunch) {
            # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
            $this->integrityRepositoryPool->get($area)
                ->saveBunch($bunch);
        }
    }
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (https://github.com/smokeday-com/m/issues/89, remove >= 2.4.7-p11)
}
