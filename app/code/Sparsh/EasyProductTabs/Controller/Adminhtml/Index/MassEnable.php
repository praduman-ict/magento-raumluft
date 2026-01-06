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

namespace Sparsh\EasyProductTabs\Controller\Adminhtml\Index;

use Magento\Framework\Controller\ResultFactory;
use Magento\Backend\App\Action\Context;
use Magento\Ui\Component\MassAction\Filter;
use Sparsh\EasyProductTabs\Model\ResourceModel\ProductTabs\CollectionFactory;
use Sparsh\EasyProductTabs\Helper\Data;

/**
 * Class MassEnable
 *
 * @category Sparsh
 * @package   Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
class MassEnable extends \Magento\Backend\App\Action
{
    /**
     * Filter
     *
     * @var Filter
     */
    protected $filter;
    /**
     * CollectionFactory
     *
     * @var CollectionFactory
     */
    protected $collectionFactory;
    /**
     * @var Data
     */
    private $data;

    /**
     * MassEnable constructor.
     * @param Context $context
     * @param Filter $filter
     * @param CollectionFactory $collectionFactory
     * @param Data $data
     */
    public function __construct(
        Context $context,
        Filter $filter,
        CollectionFactory $collectionFactory,
        Data $data
    ) {
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;
        $this->data = $data;
        parent::__construct($context);
    }

    /**
     * Execute action
     *
     * @return \Magento\Backend\Model\View\Result\Redirect
     * @throws \Magento\Framework\Exception\LocalizedException|\Exception
     */
    public function execute()
    {
        $collection = $this->filter->getCollection($this->collectionFactory->create());

        foreach ($collection as $item) {
            if ($item->getType() == 'default' && $this->data->canEditDefaultTabs() == 0) {
                $ids[] = $item->getId();
            } else {
                $item->setIsActive(true);
                $item->save();
            }
        }

        if (!empty($ids)) {
            $this->messageManager->addError(__('Id(s) '. implode(",", $ids) . ' can not be enabled. Please allow to edit default tabs from configurations.'));
        } else {
            $this->messageManager->addSuccess(__('A total of %1 record(s) have been enabled.', $collection->getSize()));
        }

        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        return $resultRedirect->setPath('*/*/');
    }
}
