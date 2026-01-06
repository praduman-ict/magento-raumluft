<?php
/**
 * Sparsh  EasyProductTabs Module
 * php version 7.0.31
 *
 * @category Sparsh
 * @package   Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */

namespace Sparsh\EasyProductTabs\Controller\Adminhtml\Index;

use Sparsh\EasyProductTabs\Helper\Data;
use Sparsh\EasyProductTabs\Model\ProductTabs;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\Session;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;

/**
 * Class Edit
 *
 * @category Sparsh
 * @package   Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
class Edit extends \Magento\Backend\App\Action
{
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var ProductTabs
     */
    protected $model;

    /**
     * @var Session
     */
    private $session;

    /**
     * @var Data
     */
    private $data;

    /**
     * @var Registry
     */
    private $_coreRegistry;

    /**
     * Edit constructor.
     * @param Context $context
     * @param Registry $coreRegistry
     * @param PageFactory $resultPageFactory
     * @param ProductTabs $model
     * @param Session $session
     * @param Data $data
     */
    public function __construct(
        Context $context,
        Registry $coreRegistry,
        PageFactory $resultPageFactory,
        ProductTabs $model,
        Session $session,
        Data $data
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->model = $model;
        $this->_coreRegistry = $coreRegistry;
        $this->session = $session;
        $this->data = $data;
        parent::__construct($context);
    }

    /**
     * Edit action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($this->data->getIsEnabled() == 0) {
            return $resultRedirect->setPath('admin/dashboard/index', ['_current' => true]);
        }
        $resultPage = $this->resultPageFactory->create();
        $id = $this->getRequest()->getParam('id');
        $type = $this->model->load($id)->getType();
        if ($type == 'default' && $this->data->canEditDefaultTabs() == 0) {
            $this->messageManager->addError(__('Please allow to edit default tabs from configurations.'));
            return $resultRedirect->setPath('*/*/');
        }
        if ($id) {
            $this->model->load($id);
            if (!$this->model->getData('tab_id')) {
                $this->messageManager->addError(__('This tab is no longer exists.'));
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('*/*/');
            }
            $this->model->getConditions()->setJsFormObject('sparsh_product_tabs_form');
        }
        $data = $this->session->getFormData(true);

        if (!empty($data)) {
            $this->model->setData($data);
        }

        $this->_coreRegistry->register('Sparsh_EasyProductTabs', $this->model);

        $resultPage = $this->initPage($resultPage);
        $resultPage->addBreadcrumb(
            $id ? __('Edit Tab') : __('New Tab'),
            $id ? __('Edit Tab') : __('New Tab')
        );
        $resultPage->getConfig()->getTitle()
            ->prepend($this->model->
            getId() ? $this->model->getName() : __('New Tab'));
        return $resultPage;
    }

    /**
     * @param $resultPage
     * @return mixed
     */
    protected function initPage($resultPage)
    {
        $resultPage->setActiveMenu('Sparsh_EasyProductTabs::product_tabs')
            ->addBreadcrumb(__('Sparsh'), __('Product tabs'));

        return $resultPage;
    }
}
