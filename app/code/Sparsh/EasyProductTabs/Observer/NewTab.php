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

namespace Sparsh\EasyProductTabs\Observer;

use Sparsh\EasyProductTabs\Model\TabConfig;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Sparsh\EasyProductTabs\Helper\Data;

/**
 * Class NewTab
 *
 * @category Sparsh
 * @package  Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
class NewTab implements ObserverInterface
{
    /**
     * @var string PARENT_BLOCK_NAME
     */
    const PARENT_BLOCK_NAME = 'product.info.details';

    /**
     * @var string RENDERING_TEMPLATE
     */
    const RENDERING_TEMPLATE = 'Sparsh_EasyProductTabs::addtab.phtml';

    /**
     * @var TabConfig $tabs
     */
    private $tabs;

    /**
     * NewTab constructor.
     *
     * @param TabConfig $tabs
     */
    public function __construct(
        TabConfig $tabs,
        Data $data
    ) {
        $this->tabs = $tabs;
        $this->data = $data;
    }

    /**
     * @param Observer $observer
     * @throws \Exception
     */
    public function execute(Observer $observer)
    {
        /** @var \Magento\Framework\View\Layout $layout */
        $layout = $observer->getLayout();
        $blocks = $layout->getAllBlocks();
        if ($this->data->getIsEnabled()) {
            foreach ($blocks as $key => $block) {
                /** @var \Magento\Framework\View\Element\Template $block */
                if ($block->getNameInLayout() == self::PARENT_BLOCK_NAME) {
                    foreach ($this->tabs->getTabs() as $key => $tab) {
                        if ($tab['type'] == 'default' && $this->data->canEditDefaultTabs() == 1) {
                            if (strpos($tab['description'], '{{set_as_default}}') === false) {
                                $alias = $block->getLayout()->getElementAlias($key);
                                if (!empty($block->getChildBlock($alias)->getChildNames())) {
                                    $removeElement = $block->getChildBlock($alias)->getChildNames();
                                    foreach ($removeElement as $remove) {
                                        $block->getLayout()->unsetElement($remove);
                                    }
                                } else {
                                    $block->getChildBlock($alias)->addChild(
                                        $alias,
                                        \Magento\Catalog\Block\Product\View::class,
                                        [
                                            'template' => self::RENDERING_TEMPLATE,
                                            'title' => $tab['title'],
                                            'jsLayout' => [
                                                $tab
                                            ]
                                        ]
                                    );
                                    if (strpos($tab['title'], '{{set_as_default}}') === false) {
                                        $block->getChildBlock($alias)->setData('title', $tab['title']);
                                    }
                                    $block->getChildBlock($alias)->setData('sort_order', $tab['sortOrder']);
                                }
                            } else {
                                $alias = $block->getLayout()->getElementAlias($key);
                                 $block->getChildBlock($alias)->addChild(
                                     $alias,
                                     \Magento\Catalog\Block\Product\View::class,
                                     [
                                        'template' => self::RENDERING_TEMPLATE,
                                        'title' => $tab['title'],
                                        'jsLayout' => [
                                            $tab
                                        ]
                                     ]
                                 );
                                if (strpos($tab['title'], '{{set_as_default}}') === false) {
                                    $block->getChildBlock($alias)->setData('title', $tab['title']);
                                }
                                $block->getChildBlock($alias)->setData('sort_order', $tab['sortOrder']);
                            }
                        } else {
                            $block->addChild(
                                $key,
                                \Magento\Catalog\Block\Product\View::class,
                                [
                                    'template' => self::RENDERING_TEMPLATE,
                                    'title' => $tab['title'],
                                    'sort_order' => $tab['sortOrder'],
                                    'jsLayout' => [
                                        $tab
                                    ]
                                ]
                            );
                        }
                    }
                }
            }
        }
    }
}
