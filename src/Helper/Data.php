<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionStore\Helper;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionStore\Model\EnabledSetting;
use Magento\Catalog\Model\ResourceModel\Product\Option\Collection;
use Magento\Store\Model\Store;

/**
 * Adds the setting "Enabled" to collections of options.
 */
class Data
{
    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Adds the setting for the store view as "enabled"; it is null if there is none.
     *
     * @param Collection $collection
     * @param int|string $storeId
     *
     * @return void
     */
    public function addEnabledToResult(Collection $collection, int|string $storeId): void
    {
        if ($collection->isLoaded() || $collection->hasFlag('enabled')) {
            return;
        }

        $tables = [
            'default' => Store::DEFAULT_STORE_ID,
            'store'   => $this->variables->intValue($storeId)
        ];

        foreach ($tables as $prefix => $tableStoreId) {
            $alias = $prefix . '_option_enabled';

            $collection->getSelect()->joinLeft(
                [$alias => $collection->getTable(EnabledSetting::TABLE_NAME)],
                sprintf(
                    '%s.option_id = main_table.option_id AND %s.store_id = %d',
                    $alias,
                    $alias,
                    $tableStoreId
                ),
                [$prefix . '_enabled' => 'enabled']
            );
        }

        $collection->getSelect()->columns(['enabled' => $this->getEnabledExpression($collection)]);

        $collection->setFlag('enabled', true);
    }

    /**
     * Removes the options that are disabled for the store view.
     *
     * @param Collection $collection
     * @param int|string $storeId
     *
     * @return void
     */
    public function addEnabledFilterToResult(Collection $collection, int|string $storeId): void
    {
        if ($collection->isLoaded() || $collection->hasFlag('enabled_filter')) {
            return;
        }

        $this->addEnabledToResult($collection, $storeId);

        $collection->getSelect()->where(
            sprintf('COALESCE(%s, 1) = ?', $this->getEnabledExpression($collection)),
            1
        );

        $collection->setFlag('enabled_filter', true);
    }

    /**
     * Returns the setting of the store view or the default one.
     *
     * @param Collection $collection
     *
     * @return string
     */
    private function getEnabledExpression(Collection $collection): string
    {
        return (string)$collection->getConnection()->getIfNullSql(
            'store_option_enabled.enabled',
            'default_option_enabled.enabled'
        );
    }
}
