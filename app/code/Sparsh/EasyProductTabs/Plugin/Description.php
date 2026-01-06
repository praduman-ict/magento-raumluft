<?php
/**
 * Sparsh EasyProductTabs Module
 * php version 7.0.31
 *
 * @category Sparsh
 * @package  Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
namespace Sparsh\EasyProductTabs\Plugin;

use Sparsh\EasyProductTabs\Helper\Data;
use Sparsh\EasyProductTabs\Model\TabConfig;

/**
 * Class Description
 *
 * @category Sparsh
 * @package  Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
class Description
{
    /**
     * @var TabConfig $tabs
     */
    private $tabs;

    /**
     * @var Data
     */
    protected $data;

    /**
     * Description constructor.
     * @param TabConfig $tabs
     * @param Data $data
     */
    public function __construct(
        TabConfig $tabs,
        Data $data
    ) {
        $this->tabs = $tabs;
        $this->data = $data;
    }

    /**
     * @param \Magento\Catalog\Block\Product\View\Details $subject
     * @param $result
     * @return array
     * @throws \Exception
     */
    public function afterGetGroupChildNames(
        \Magento\Catalog\Block\Product\View\Details $subject,
        $result
    ) {
        if (!empty($this->tabs->getTabs()) && $this->data->getIsEnabled() == 1) {
            $keys = [];
            $defaultArray = $result;
            foreach ($this->tabs->getTabs() as $key => $tab) {
                $sortOrder = ($tab['sortOrder'] != null) ? $tab['sortOrder'] : 45;
                if ($tab['type'] == "default") {
                    $keys[] = $key;
                }
                if (!in_array($key, $result)) {
                    $result = array_merge($result, [ $sortOrder => 'product.info.details.' . $key]);
                }
            }
            if (!empty($keys)) {
                foreach ($defaultArray as $data) {
                    if (!in_array($data, $keys)) {
                        $result = array_diff($result, [$data]);
                    }
                }
            }
        }
        return $result;
    }
}
