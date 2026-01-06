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
namespace Sparsh\EasyProductTabs\Ui\Component\DataProvider;

use Magento\Ui\DataProvider\AbstractDataProvider;
use \Sparsh\EasyProductTabs\Model\ResourceModel\ProductTabs\CollectionFactory;

/**
 * Class ProductTabsProvider
 *
 * @category Sparsh
 * @package  Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
class ProductTabsProvider extends AbstractDataProvider
{
    /**
     * @var \Sparsh\EasyProductTabs\Model\ResourceModel\ProductTabs\Collection
     */
    protected $collection;

    /**
     * LoadedData
     *
     * @var array
     */
    protected $loadedData;

    /**
     * ProductTabsProvider Constructor
     *
     * @param string                 $name                  name
     * @param string                 $primaryFieldName      primaryFieldName
     * @param string                 $requestFieldName      requestFieldName
     * @param CollectionFactory      $pageCollectionFactory DeleteAccountFactory
     * @param array                  $meta                  meta
     * @param array                  $data                  data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $pageCollectionFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $pageCollectionFactory->create();
        $this->meta = $this->prepareMeta($this->meta);
        parent::__construct(
            $name,
            $primaryFieldName,
            $requestFieldName,
            $meta,
            $data
        );
    }

    /**
     * Prepares Meta
     *
     * @param array $meta meta
     *
     * @return array
     */
    public function prepareMeta(array $meta)
    {
        return $meta;
    }

    /**
     * Get data
     *
     * @return array
     */
    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }

        $items = $this->collection->getItems();
        $this->loadedData = [];

        foreach ($items as $contact) {
            $this->loadedData[$contact->getData('tab_id')] = $contact->getData();
        }
        
        return $this->loadedData;
    }
}
