<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionStore\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionStore\Model\EnabledSetting;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Store\Model\Store;

/**
 * Saves the setting "Enabled" with the option of a product.
 */
class ModelSaveAfter implements ObserverInterface
{
    /**
     * @param EnabledSetting $enabledSetting
     * @param Variables $variables
     */
    public function __construct(protected EnabledSetting $enabledSetting, protected Variables $variables)
    {
    }

    /**
     * Saves the setting for the store view, if the option has one: other code can save options without it.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $option = $observer->getData('object');

        if (! $option instanceof Option || $this->variables->isEmpty($option->getData('enabled'))) {
            return;
        }

        $this->enabledSetting->save(
            $this->variables->intValue($option->getId()),
            $this->variables->intValue($option->getData('store_id') ?? Store::DEFAULT_STORE_ID),
            (bool)$option->getData('enabled')
        );
    }
}
