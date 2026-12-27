<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionStore\Plugin\Catalog\Model\ResourceModel\Product\Option;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionStore\Model\EnabledSetting;
use Magento\Catalog\Model\Product\Option\Value as OptionValue;
use Magento\Catalog\Model\ResourceModel\Product\Option\Value as OptionValueResource;

/**
 * Copies the settings of the options if a product is duplicated.
 */
class Value
{
    /**
     * @param EnabledSetting $enabledSetting
     * @param Variables $variables
     */
    public function __construct(protected EnabledSetting $enabledSetting, protected Variables $variables)
    {
    }

    /**
     * Copies the settings with the values: only here, Magento passes the IDs of both options, also without values.
     *
     * @param OptionValueResource $subject
     * @param OptionValue $result
     * @param OptionValue $object
     * @param int|string $oldOptionId
     * @param int|string $newOptionId
     *
     * @return OptionValue
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterDuplicate(
        OptionValueResource $subject,
        OptionValue $result,
        OptionValue $object,
        $oldOptionId,
        $newOptionId
    ): OptionValue {
        $this->enabledSetting->duplicate(
            $this->variables->intValue($oldOptionId),
            $this->variables->intValue($newOptionId)
        );

        return $result;
    }
}
