<?php
namespace Sparsh\Testimonials\Controller\Adminhtml\Manage;

/**
 * Class Edit
 * @package Sparsh\Testimonials\Controller\Adminhtml\Manage
 */
class Edit extends \Magento\Backend\App\Action
{

    protected $resultPageFactory;

    /**
     * Edit constructor.
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\View\Result\PageFactory $resultPageFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        parent::__construct($context);
    }

    /**
     * @return \Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\ResultInterface|\Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        $id = $this->getRequest()->getParam('testimonial_id');
        $resultPage=$this->resultPageFactory->create();
       
        $resultPage->getConfig()->getTitle()
            ->prepend($id ? __('Edit Testimonial') : __('Add New Testimonial'));
        $resultPage->setActiveMenu('Sparsh_Testimonials::testimonials_manage');
        return $resultPage;
    }
}
