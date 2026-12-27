<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionStore\Plugin\Catalog\Model\ResourceModel\Product\Option;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionStore\Helper\Data;
use Infrangible\Core\Helper\Stores;
use Magento\Catalog\Model\ResourceModel\Product\Option\Collection as OptionCollection;
use Magento\Framework\App\Area;
use Magento\Framework\App\State;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\Store;

/**
 * Loads options with the setting "Enabled" and leaves out the disabled ones outside of the admin.
 */
class Collection
{
    /**
     * @param Data $helper
     * @param Stores $storeHelper
     * @param State $state
     * @param Variables $variables
     */
    public function __construct(
        protected Data $helper,
        protected Stores $storeHelper,
        protected State $state,
        protected Variables $variables
    ) {
    }

    /**
     * Adds the setting to the options.
     *
     * @param OptionCollection $subject
     * @param OptionCollection $result
     * @param int|string $storeId
     *
     * @return OptionCollection
     */
    public function afterGetOptions(OptionCollection $subject, OptionCollection $result, $storeId): OptionCollection
    {
        $this->helper->addEnabledToResult($subject, $storeId);

        return $result;
    }

    /**
     * Adds the setting to the options and removes the disabled ones, before they are loaded with their values.
     *
     * @param OptionCollection $subject
     * @param int|string|null $storeId
     *
     * @return void
     * @throws NoSuchEntityException
     */
    public function beforeAddValuesToResult(OptionCollection $subject, $storeId = null): void
    {
        $storeId = $this->variables->intValue($storeId ?? $this->storeHelper->getStore()->getId());

        $this->helper->addEnabledToResult($subject, $storeId);

        if ($storeId !== Store::DEFAULT_STORE_ID && ! $this->isAdmin()) {
            $this->helper->addEnabledFilterToResult($subject, $storeId);
        }
    }

    /**
     * Checks if the options are loaded in the admin, where the disabled ones have to be editable.
     *
     * @return bool
     */
    private function isAdmin(): bool
    {
        try {
            return $this->state->getAreaCode() === Area::AREA_ADMINHTML;
        } catch (LocalizedException) {
            // scripts do not have to set an area
            return false;
        }
    }
}
