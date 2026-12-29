<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Magento\Csp\Model;

/**
 * Collector of Integrity objects.
 */
class SubresourceIntegrityCollector
{
    /**
     * @var array
     */
    private array $data = [];

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    /**
     * Collects given Integrity object.
     *
     * @param SubresourceIntegrity $integrity
     *
     * @return void
     */
    public function collect(SubresourceIntegrity $integrity): void
    {
        $this->data[] = $integrity;
    }

    /**
     * Provides all collected Integrity objects.
     *
     * @return SubresourceIntegrity[]
     */
    public function release(): array
    {
        return $this->data;
    }
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (https://github.com/smokeday-com/m/issues/89, remove >= 2.4.7-p11)
}
