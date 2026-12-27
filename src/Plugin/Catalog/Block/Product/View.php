<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionStore\Plugin\Catalog\Block\Product;

use Magento\Catalog\Block\Product\View as ProductView;

/**
 * Hides the block of the options if all options of the product are disabled for the store view.
 */
class View
{
    /**
     * Checks if there is an option left.
     *
     * @param ProductView $subject
     * @param bool $result
     *
     * @return bool
     */
    public function afterHasOptions(ProductView $subject, $result): bool
    {
        return $result && count($subject->getProduct()->getOptions() ?? []) > 0;
    }
}
