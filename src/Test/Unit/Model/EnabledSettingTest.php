<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionStore\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionStore\Model\EnabledSetting;
use Infrangible\Core\Helper\Database;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Select;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;

/**
 * Tests storing the setting of an option.
 */
class EnabledSettingTest extends TestCase
{
    /**
     * The default setting is always stored.
     *
     * @return void
     */
    public function testSavesDefault(): void
    {
        $this->assertSame([['option_id' => 5, 'store_id' => 0, 'enabled' => 1]], $this->save(0, true, null));
        $this->assertSame([['option_id' => 5, 'store_id' => 0, 'enabled' => 0]], $this->save(0, false, '1'));
    }

    /**
     * A store view only keeps a setting that differs from the default one, which is enabled if there is none.
     *
     * @return void
     */
    public function testSavesStoreView(): void
    {
        $this->assertSame([['option_id' => 5, 'store_id' => 2, 'enabled' => 0]], $this->save(2, false, '1'));
        $this->assertSame([['option_id' => 5, 'store_id' => 2, 'enabled' => 0]], $this->save(2, false, null));
        $this->assertSame([['option_id' => 5, 'store_id' => 2, 'enabled' => 1]], $this->save(2, true, '0'));

        $deleted = [['option_id = ?' => 5, 'store_id = ?' => 2]];

        $this->assertSame($deleted, $this->save(2, true, '1'));
        $this->assertSame($deleted, $this->save(2, true, null));
        $this->assertSame($deleted, $this->save(2, false, '0'));
    }

    /**
     * All settings of the option are copied.
     *
     * @return void
     */
    public function testDuplicate(): void
    {
        $rows = [
            ['option_id' => '7', 'store_id' => '0', 'enabled' => '1'],
            ['option_id' => '7', 'store_id' => '2', 'enabled' => '0']
        ];

        $changes = [];

        $databaseHelper = $this->createDatabaseHelper($changes);
        $databaseHelper->method('fetchAll')->willReturn($rows);

        (new EnabledSetting($databaseHelper, new Variables()))->duplicate(5, 7);

        $this->assertSame($rows, $changes);
    }

    /**
     * Saves the setting of the option 5 and returns the rows that are stored, or the conditions of the deleted ones.
     *
     * @param int $storeId
     * @param bool $isEnabled
     * @param string|null $default
     *
     * @return array
     * @phpstan-return array<int, mixed>
     */
    private function save(int $storeId, bool $isEnabled, ?string $default): array
    {
        $changes = [];

        $databaseHelper = $this->createDatabaseHelper($changes);
        $databaseHelper->method('fetchOne')->willReturn($default);

        (new EnabledSetting($databaseHelper, new Variables()))->save(5, $storeId, $isEnabled);

        return $changes;
    }

    /**
     * Creates a database that records its changes.
     *
     * @param array $changes
     *
     * @phpstan-param array<int, mixed> $changes
     *
     * @return Database&Stub
     */
    private function createDatabaseHelper(array &$changes): Database&Stub
    {
        $record = function (string $tableName, array $data) use (&$changes): int {
            $changes[] = $data;

            return 1;
        };

        $connection = $this->createStub(AdapterInterface::class);
        $connection->method('insertOnDuplicate')->willReturnCallback($record);
        $connection->method('delete')->willReturnCallback($record);

        $databaseHelper = $this->createStub(Database::class);
        $databaseHelper->method('getDefaultConnection')->willReturn($connection);
        $databaseHelper->method('getTableName')->willReturnArgument(0);
        $databaseHelper->method('select')->willReturn($this->createStub(Select::class));

        return $databaseHelper;
    }
}
