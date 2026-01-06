<?php
/**
 * Sparsh EasyProductTabs
 * php version 7.0.31
 *
 * @category Sparsh
 * @package   Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */

namespace Sparsh\EasyProductTabs\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

/**
 * Class Data
 *
 * @category Sparsh
 * @package   Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
class Data extends AbstractHelper
{
    /**
     * Path to configuration
     */
    const CONFIG_MODULE_PATH = 'sparsh_easy_product_tabs/';

    /**
     * Get system configuration value
     */
    public function getConfigValue($field, $storeId = null)
    {
        return $this->scopeConfig->getValue(
            $field,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get system configuration value of Enabled
     */
    public function getIsEnabled()
    {
        return $this->getConfigValue(self::CONFIG_MODULE_PATH .'general/enabled');
    }

    /**
     * Get system configuration value of allows to edit default product tabs
     */
    public function canEditDefaultTabs()
    {
        return $this->getConfigValue(self::CONFIG_MODULE_PATH .'general/edit_default_tabs_enabled');
    }
}
