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
namespace Sparsh\EasyProductTabs\Plugin\Product\View;

use Sparsh\EasyProductTabs\Model\TabConfig;
use Sparsh\EasyProductTabs\Helper\Data;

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
     * @param \Magento\Catalog\Block\Product\View\Description $subject
     * @throws \Exception
     */
    public function beforeToHtml(\Magento\Catalog\Block\Product\View\Description $subject)
    {
        if (!empty($this->tabs->getTabs()) && $this->data->canEditDefaultTabs() == 1 && $subject->getNameInLayout() == 'product.info.description') {
            if ($subject->getData('callPlugin') == 1) {
                $subject->setTemplate('Magento_Catalog::product/view/attribute.phtml');
            } else {
                foreach ($this->tabs->getTabs() as $key => $tab) {
                    if ($key == "product.info.description") {
                        if ($subject->getTemplate() === 'Magento_Catalog::product/view/attribute.phtml') {
                            if (strpos($tab['description'], '{{set_as_default}}') !== false) {
                                $subject->setTemplate('Sparsh_EasyProductTabs::addtab.phtml')->setData('description', 1);
                            } else {
                                $subject->setTemplate('Sparsh_EasyProductTabs::addtab.phtml');
                            }
                        }
                    }
                }
            }
        }
    }
}
