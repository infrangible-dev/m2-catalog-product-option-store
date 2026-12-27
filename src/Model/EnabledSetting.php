<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionStore\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Database;
use Magento\Framework\DB\Sql\Expression;
use Magento\Store\Model\Store;

/**
 * Stores for which store views the options are enabled.
 */
class EnabledSetting
{
    /** @var string */
    public const TABLE_NAME = 'catalog_product_option_enabled';

    /**
     * @param Database $databaseHelper
     * @param Variables $variables
     */
    public function __construct(protected Database $databaseHelper, protected Variables $variables)
    {
    }

    /**
     * Saves the setting of an option.
     *
     * Store views only keep a setting that differs from the default one, so that they follow its later changes.
     *
     * @param int $optionId
     * @param int $storeId
     * @param bool $isEnabled
     *
     * @return void
     */
    public function save(int $optionId, int $storeId, bool $isEnabled): void
    {
        $connection = $this->databaseHelper->getDefaultConnection();
        $tableName = $this->databaseHelper->getTableName(self::TABLE_NAME);

        if ($storeId !== Store::DEFAULT_STORE_ID && $isEnabled === $this->isEnabledByDefault($optionId)) {
            $connection->delete($tableName, ['option_id = ?' => $optionId, 'store_id = ?' => $storeId]);

            return;
        }

        $connection->insertOnDuplicate(
            $tableName,
            ['option_id' => $optionId, 'store_id' => $storeId, 'enabled' => (int)$isEnabled],
            ['enabled']
        );
    }

    /**
     * Copies the settings of an option to the one of a duplicated product.
     *
     * @param int $optionId
     * @param int $newOptionId
     *
     * @return void
     */
    public function duplicate(int $optionId, int $newOptionId): void
    {
        $connection = $this->databaseHelper->getDefaultConnection();
        $tableName = $this->databaseHelper->getTableName(self::TABLE_NAME);

        $select = $this->databaseHelper->select(
            $tableName,
            ['option_id' => new Expression((string)$newOptionId), 'store_id', 'enabled']
        );
        $select->where('option_id = ?', $optionId);

        foreach ($this->databaseHelper->fetchAll($select) as $row) {
            $connection->insertOnDuplicate($tableName, $row, ['enabled']);
        }
    }

    /**
     * Checks if the option is enabled in store views without their own setting; it is, if nothing was saved.
     *
     * @param int $optionId
     *
     * @return bool
     */
    private function isEnabledByDefault(int $optionId): bool
    {
        $select = $this->databaseHelper->select(
            $this->databaseHelper->getTableName(self::TABLE_NAME),
            ['enabled']
        );
        $select->where('option_id = ?', $optionId);
        $select->where('store_id = ?', Store::DEFAULT_STORE_ID);

        $enabled = $this->databaseHelper->fetchOne($select);

        return $this->variables->isEmpty($enabled) || $this->variables->intValue($enabled) === 1;
    }
}
