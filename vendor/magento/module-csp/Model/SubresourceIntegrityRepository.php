<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Magento\Csp\Model;
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)

use Magento\Framework\App\CacheInterface;
use Magento\Framework\Serialize\SerializerInterface;
# 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)

/**
 * Class contains methods equivalent to repository design to manage SRI hashes in cache.
 */
class SubresourceIntegrityRepository
{
    /**
     * Cache prefix.
     *
     * @var string
     */
    # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
    private const CACHE_PREFIX = 'INTEGRITY';

    /**
     * @var array|null
     */
    private ?array $data = null;

    /**
     * @var string|null
     */
    private ?string $context;

    /**
     * @var CacheInterface
     */
    # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
    private CacheInterface $cache;

    /**
     * @var SerializerInterface
     */
    private SerializerInterface $serializer;

    /**
     * @var SubresourceIntegrityFactory
     */
    private SubresourceIntegrityFactory $integrityFactory;

    /**
     * @param CacheInterface $cache
     * @param SerializerInterface $serializer
     * @param SubresourceIntegrityFactory $integrityFactory
     * @param string|null $context
     */
    public function __construct(
        CacheInterface $cache,
        SerializerInterface $serializer,
        SubresourceIntegrityFactory $integrityFactory,
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
        ?string $context = null
    ) {
        $this->cache = $cache;
        $this->serializer = $serializer;
        $this->integrityFactory = $integrityFactory;
        $this->context = $context;
    # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
    }

    /**
     * Gets an Integrity object by path.
     *
     * @param string $path
     *
     * @return SubresourceIntegrity|null
     */
    public function getByPath(string $path): ?SubresourceIntegrity
    {
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
        $data = $this->getData();

        if (isset($data[$path])) {
            return $this->integrityFactory->create(
                [
                    "data" => [
                        "path" => $path,
                        "hash" => $data[$path]
                    ]
                ]
            );
        }

        return null;
    }

    /**
     * Gets all available Integrity objects.
     *
     * @return SubresourceIntegrity[]
     */
    public function getAll(): array
    {
        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
        $result = [];

        foreach ($this->getData() as $path => $hash) {
            $result[] = $this->integrityFactory->create(
                [
                    "data" => [
                        "path" => $path,
                        "hash" => $hash
                    ]
                ]
            );
        }

        return $result;
    }

    /**
     * Saves Integrity object.
     *
     * @param SubresourceIntegrity $integrity
     *
     * @return bool
     */
    public function save(SubresourceIntegrity $integrity): bool
    {
        $data = $this->getData();

        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
        $data[$integrity->getPath()] = $integrity->getHash();

        $this->data = $data;

        return $this->cache->save(
            $this->serializer->serialize($this->data),
            $this->getCacheKey(),
            [self::CACHE_PREFIX]
        );
    }

    /**
     * Saves a bunch of Integrity objects.
     *
     * @param SubresourceIntegrity[] $bunch
     *
     * @return bool
     */
    public function saveBunch(array $bunch): bool
    {
        $data = $this->getData();

        foreach ($bunch as $integrity) {
            # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
            $data[$integrity->getPath()] = $integrity->getHash();
        }

        $this->data = $data;

        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
        return $this->cache->save(
            $this->serializer->serialize($this->data),
            $this->getCacheKey(),
            [self::CACHE_PREFIX]
        );
    }

    /**
     * Deletes all Integrity objects.
     *
     * @return bool
     */
    public function deleteAll(): bool
    {
        $this->data = null;

        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
        return $this->cache->remove(
            $this->getCacheKey()
        );
    }

    /**
     * Loads integrity data from a storage.
     *
     * @return array
     */
    private function getData(): array
    {
        if ($this->data === null) {
            # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
            $cache = $this->cache->load($this->getCacheKey());

            $this->data = $cache ? $this->serializer->unserialize($cache) : [];
        }

        return $this->data;
    }

    /**
     * Gets a cache key based on current context.
     *
     * @return string
     */
    # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
    private function getCacheKey(): string
    {
        $cacheKey = self::CACHE_PREFIX;

        if ($this->context) {
            $cacheKey .= "_" . $this->context;
        }

        # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (Revert_AC-15165, mtime 2025-12-15, https://github.com/smokeday-com/m/issues/85, remove >= 2.4.7-p11)
        return $cacheKey;
    }
}
