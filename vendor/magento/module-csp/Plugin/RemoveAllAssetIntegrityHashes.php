<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Magento\Csp\Plugin;

use Magento\Framework\App\Area;
use Magento\Deploy\Package\Package;
use Magento\Deploy\Console\DeployStaticOptions;
use Magento\Deploy\Service\DeployStaticContent;
use Magento\Csp\Model\SubresourceIntegrityRepositoryPool;
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)

/**
 * Plugin that removes existing integrity hashes for all assets.
 */
class RemoveAllAssetIntegrityHashes
{
    /**
     * @var SubresourceIntegrityRepositoryPool
     */
    private SubresourceIntegrityRepositoryPool $integrityRepositoryPool;
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)

    /**
     * @param SubresourceIntegrityRepositoryPool $integrityRepositoryPool
     */
    public function __construct(
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
        SubresourceIntegrityRepositoryPool $integrityRepositoryPool
    ) {
        $this->integrityRepositoryPool = $integrityRepositoryPool;
    # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
    }

    /**
     * Removes existing integrity hashes before static content deploy
     *
     * @param DeployStaticContent $subject
     * @param array $options
     *
     * @return void
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforeDeploy(
        DeployStaticContent $subject,
        array $options
    ): void {
        if (PHP_SAPI == 'cli' && !$this->isRefreshContentVersionOnly($options)) {
            foreach ([Package::BASE_AREA, Area::AREA_FRONTEND, Area::AREA_ADMINHTML] as $area) {
                $this->integrityRepositoryPool->get($area)
                    ->deleteAll();
            }
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
        }
    }

    /**
     * Checks if only version refresh is requested.
     *
     * @param array $options
     *
     * @return bool
     */
    private function isRefreshContentVersionOnly(array $options): bool
    {
        return isset($options[DeployStaticOptions::REFRESH_CONTENT_VERSION_ONLY])
            && $options[DeployStaticOptions::REFRESH_CONTENT_VERSION_ONLY];
    }
}
