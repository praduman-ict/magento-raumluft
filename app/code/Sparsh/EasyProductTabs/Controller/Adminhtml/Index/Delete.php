<?php
/**
 * Sparsh EasyProductTabs
 * php version 7.0.31
 *
 * @category Sparsh
 * @package  Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */

namespace Sparsh\EasyProductTabs\Controller\Adminhtml\Index;

use Sparsh\EasyProductTabs\Model\ProductTabs;
use Magento\Backend\App\Action;

/**
 * Class Delete
 *
 * @category Sparsh
 * @package  Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
class Delete extends Action
{
    /**
     * ProductTabs Model
     *
     * @param array
     */
    protected $model;

    /**
     * Delete constructor.
     * @param Action\Context $context
     * @param ProductTabs $model
     */
    public function __construct(
        Action\Context $context,
        ProductTabs $model
    ) {
        $this->model = $model;
        parent::__construct($context);
    }

    /**
     * Delete action
     *
     * @return $this
     */
    public function execute()
    {
        $id = $this->getRequest()->getParam('id');
        $resultRedirect = $this->resultRedirectFactory->create();
        $type = $this->model->load($id)->getType();
        if ($type == 'default') {
            $this->messageManager->addError(__('You can not delete default tabs. You can disable it.'));
            return $resultRedirect->setPath('*/*/');
        }
        if ($id) {
            try {
                $this->model->load($id);
                $this->model->delete();
                $this->messageManager->addSuccess(__('Product tab has been deleted successfully.'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addError($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
            }
        }
        $this->messageManager->addError(__('We can\'t find product tab to delete.'));
        return $resultRedirect->setPath('*/*/');
    }
}
