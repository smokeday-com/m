<?php
/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Magento\Elasticsearch\Model\Indexer\Fulltext\Plugin\Category\Product\Action;

use Magento\Catalog\Model\Indexer\Category\Product\TableMaintainer;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Indexer\IndexerRegistry;
use Magento\CatalogSearch\Model\Indexer\Fulltext as FulltextIndexer;
use Magento\Catalog\Model\Indexer\Category\Product\Action\Rows as ActionRows;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\DB\Adapter\AdapterInterface;

/**
 * Catalog search indexer plugin for catalog category products assignment.
 */
class Rows
{
    /**
     * @var IndexerRegistry
     */
    private $indexerRegistry;

    /**
     * @var StoreManagerInterface
     */
    private $storeManager;

    /**
     * @var AdapterInterface
     */
    private $connection;

    /**
     * @var TableMaintainer
     */
    private $tableMaintainer;

    /**
     * @param IndexerRegistry $indexerRegistry
     * @param StoreManagerInterface $storeManager
     * @param ResourceConnection $resource
     * @param TableMaintainer $tableMaintainer
     */
    public function __construct(
        IndexerRegistry $indexerRegistry,
        StoreManagerInterface $storeManager,
        ResourceConnection $resource,
        TableMaintainer $tableMaintainer
    ) {
        $this->indexerRegistry = $indexerRegistry;
        $this->storeManager = $storeManager;
        $this->connection = $resource->getConnection();
        $this->tableMaintainer = $tableMaintainer;
    }

    /**
     * Reindex after catalog category product reindex.
     *
     * @param ActionRows $subject
     * @param ActionRows $result
     * @param array $entityIds
     * @param bool $useTempTable
     * @return ActionRows
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterExecute(
        ActionRows $subject,
        ActionRows $result,
        array $entityIds,
        bool $useTempTable = false
    ): ActionRows {
        $indexer = $this->indexerRegistry->get(FulltextIndexer::INDEXER_ID);
        if (!empty($entityIds) && $indexer->isScheduled()) {
            # 2026-10-28 Dmitrii Fediuk https://github.com/dmitrii-fediuk
            # "Eliminate all-category FPC eviction fan-out in Magento_Elasticsearch IndexerHandler::updateCacheContext() and Category\Product\Action\Rows":
            # https://github.com/smokeday-com/m/issues/41
            if (method_exists($subject, 'getAffectedProductIds')) {
                $productIds = $subject->getAffectedProductIds();
            } else {
                $productIds = [];

                foreach ($this->storeManager->getStores() as $store) {
                    $indexTable = $this->getIndexTable((int) $store->getId(), $useTempTable);
                    $productIds[] = $this->getProductIdsFromIndex($indexTable, $entityIds);
                }

                $productIds = array_merge([], ...$productIds);
            # 2026-12-29 Dmitrii Fediuk https://github.com/dmitrii-fediuk (https://github.com/smokeday-com/m/issues/89, remove >= 2.4.7-p11)
            }
            if (!empty($productIds)) {
                $indexer->getView()->getChangelog()->addList($productIds);
            }
        }

        return $result;
    }

    /**
     * Return index table name.
     *
     * @param int $storeId
     * @param bool $useTempTable
     *
     * @return string
     */
    private function getIndexTable(int $storeId, bool $useTempTable)
    {
        return $useTempTable
            ? $this->tableMaintainer->getMainReplicaTable($storeId)
            : $this->tableMaintainer->getMainTable($storeId);
    }

    /**
     * Get all category products from index table.
     *
     * @param string $indexTable
     * @param array $categoryIds
     *
     * @return array
     */
    private function getProductIdsFromIndex(string $indexTable, array $categoryIds): array
    {
        return $this->connection->fetchCol(
            $this->connection->select()
                ->from($indexTable, ['product_id'])
                ->where('category_id IN (?)', $categoryIds)
                ->distinct()
        );
    }
}
