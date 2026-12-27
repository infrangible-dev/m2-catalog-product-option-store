<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionStore\Test\Unit\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionStore\Model\EnabledSetting;
use Infrangible\CatalogProductOptionStore\Observer\ModelSaveAfter;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use PHPUnit\Framework\TestCase;

/**
 * Tests saving the setting with an option.
 */
class ModelSaveAfterTest extends TestCase
{
    /**
     * The setting is saved for the store view of the option, by default for all of them.
     *
     * @return void
     */
    public function testSavesSetting(): void
    {
        $this->assertSame([[5, 2, false]], $this->save('0', '2'));
        $this->assertSame([[5, 0, true]], $this->save('1', null));
    }

    /**
     * Options without the setting and other models are ignored.
     *
     * @return void
     */
    public function testIgnoresOthers(): void
    {
        $this->assertSame([], $this->save(null, '2'));
        $this->assertSame([], $this->save('', '2'));
        $this->assertSame([], $this->execute(new DataObject(['enabled' => '1'])));
    }

    /**
     * Saves the option 5 and returns the saved settings.
     *
     * @param string|null $enabled
     * @param string|null $storeId
     *
     * @return array
     * @phpstan-return array<int, mixed>
     */
    private function save(?string $enabled, ?string $storeId): array
    {
        $option = $this->createStub(Option::class);
        $option->method('getId')->willReturn('5');
        $option->method('getData')->willReturnMap([['enabled', null, $enabled], ['store_id', null, $storeId]]);

        return $this->execute($option);
    }

    /**
     * Executes the observer and returns the saved settings.
     *
     * @param DataObject $object
     *
     * @return array
     * @phpstan-return array<int, mixed>
     */
    private function execute(DataObject $object): array
    {
        $saved = [];

        $enabledSetting = $this->createStub(EnabledSetting::class);
        $enabledSetting->method('save')->willReturnCallback(
            function (int $optionId, int $storeId, bool $isEnabled) use (&$saved): void {
                $saved[] = [$optionId, $storeId, $isEnabled];
            }
        );

        (new ModelSaveAfter($enabledSetting, new Variables()))->execute(new Observer(['object' => $object]));

        return $saved;
    }
}
