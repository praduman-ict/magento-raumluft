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

namespace Sparsh\EasyProductTabs\Model;

use Sparsh\EasyProductTabs\Model\ResourceModel\ProductTabs\CollectionFactory;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Cms\Model\Template\FilterProvider;
use Magento\Customer\Model\Session;
use Magento\Framework\Registry;
use Sparsh\EasyProductTabs\Helper\Data;

/**
 * Class TabConfig
 *
 * @category Sparsh
 * @package  Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
class TabConfig
{
    /**
     * @var Session
     */
    private $customerSesion;

    /**
     * TabConfig constructor.
     * @param CollectionFactory $collectionFactory
     * @param StoreManagerInterface $storeManager
     * @param FilterProvider $filterProvider
     * @param Session $customerSession
     * @param Registry $registry
     * @param \Sparsh\EasyProductTabs\Model\ProductTabsFactory $productTabs
     */
    public function __construct(
        CollectionFactory $collectionFactory,
        StoreManagerInterface $storeManager,
        FilterProvider $filterProvider,
        \Magento\Customer\Model\Session $customerSesion,
        Registry $registry,
        ProductTabsFactory $productTabs,
        Data $data
    ) {
        $this->collectionFactory = $collectionFactory;
        $this->storeManager = $storeManager;
        $this->filterProvider = $filterProvider;
        $this->customerSesion = $customerSesion;
        $this->registry = $registry;
        $this->productTabs = $productTabs;
        $this->data = $data;
    }

    /**
     * Get Product Tabs
     *
     * @return array
     * @throws \Exception
     */
    public function getTabs()
    {
        if ($this->data->getIsEnabled()) {
            $tabCollection = $this->collectionFactory->create()->addFieldToSelect('*')->addFieldToFilter('is_active', ['eq' => \Sparsh\EasyProductTabs\Model\Producttabs::STATUS_ENABLED]);
            $count = 0;
            $tabs = [];
            $product = $this->registry->registry('current_product');

            foreach ($tabCollection as $tab) {
                $matchedProductIds = [];
                if (!empty($tab->getConditionsSerialized())) {
                    $matchedProductId = $this->productTabs->create()->setData('conditions_serialized', $tab->getConditionsSerialized());
                    if ($matchedProductId->getConditions()->validate($product)) {
                        $matchedProductIds[] = $product->getId();
                    }
                } else {
                    $matchedProductIds[] = $product->getId();
                }
                if (!empty($matchedProductIds) && in_array($product->getId(), $matchedProductIds)) {
                    $tabCollection->addFieldToSelect('tab_id')->addStoreFilter($tab->getId());
                    $tabCollection->addFieldToSelect('tab_id')->addCustomerGroupFilter($tab->getId());
                    $count++;
                    if (!empty($tab->getData('store_id'))) {
                        if (in_array($this->storeManager->getStore()->getId(), $tab->getData('store_id')) || in_array("0", $tab->getData('store_id'))) {
                            if (!empty($tab->getData('customer_group_id')) && in_array($this->getCustomerGroup(), $tab->getData('customer_group_id'))) {
                                if (($tab->getType() == 'default' && $this->data->canEditDefaultTabs() == 1) || $tab->getType() == 'custom') {
                                    $tabs[str_replace(" ", "_", $tab->getName())] = [
                                        'title' => $tab->getLabel(),
                                        'description' => $this->filterProvider->getPageFilter()->filter($tab->getContent()),
                                        'sortOrder' => $tab->getSortOrder(),
                                        'type' => $tab->getType()
                                    ];
                                }
                            }
                        }
                    }
                }
            }
            return $tabs;
        }
    }

    /**
     * Get current customer group ID
     *
     * @return int
     */
    public function getCustomerGroup()
    {
        if ($this->customerSesion->getCustomer()->getGroupId()) {
            return $this->customerSesion->getCustomer()->getGroupId();
        } else {
            return 0;
        }
    }
}
