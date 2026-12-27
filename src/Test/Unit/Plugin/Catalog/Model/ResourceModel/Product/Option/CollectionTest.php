<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionStore\Test\Unit\Plugin\Catalog\Model\ResourceModel\Product\Option;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionStore\Helper\Data;
use Infrangible\CatalogProductOptionStore\Plugin\Catalog\Model\ResourceModel\Product\Option\Collection;
use Infrangible\Core\Helper\Stores;
use Magento\Catalog\Model\ResourceModel\Product\Option\Collection as OptionCollection;
use Magento\Framework\App\State;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Phrase;
use Magento\Store\Model\Store;
use PHPUnit\Framework\TestCase;

/**
 * Tests where disabled options are left out.
 */
class CollectionTest extends TestCase
{
    /**
     * Disabled options are left out in store views outside of the admin, also in scripts without an area.
     *
     * @return void
     * @throws NoSuchEntityException
     */
    public function testFiltersInStoreViews(): void
    {
        $this->assertTrue($this->isFiltered('frontend', '2'));
        $this->assertTrue($this->isFiltered('graphql', 1));
        $this->assertTrue($this->isFiltered('frontend', null));
        $this->assertTrue($this->isFiltered(null, 1));
    }

    /**
     * All options are loaded in the admin and without a store view, for example to maintain products with REST.
     *
     * @return void
     * @throws NoSuchEntityException
     */
    public function testLoadsAllToEdit(): void
    {
        $this->assertFalse($this->isFiltered('adminhtml', 2));
        $this->assertFalse($this->isFiltered('webapi_rest', '0'));
        $this->assertFalse($this->isFiltered(null, 0));
    }

    /**
     * Checks if disabled options are left out; the current store view has the ID 1.
     *
     * @param string|null $areaCode
     * @param int|string|null $storeId
     *
     * @return bool
     * @throws NoSuchEntityException
     */
    private function isFiltered(?string $areaCode, int|string|null $storeId): bool
    {
        $isFiltered = false;

        $helper = $this->createStub(Data::class);
        $helper->method('addEnabledFilterToResult')->willReturnCallback(
            function () use (&$isFiltered): void {
                $isFiltered = true;
            }
        );

        $store = $this->createStub(Store::class);
        $store->method('getId')->willReturn('1');

        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getStore')->willReturn($store);

        $state = $this->createStub(State::class);

        if ($areaCode === null) {
            $state->method('getAreaCode')->willThrowException(new LocalizedException(new Phrase('No area')));
        } else {
            $state->method('getAreaCode')->willReturn($areaCode);
        }

        $plugin = new Collection($helper, $storeHelper, $state, new Variables());
        $plugin->beforeAddValuesToResult($this->createStub(OptionCollection::class), $storeId);

        return $isFiltered;
    }
}
