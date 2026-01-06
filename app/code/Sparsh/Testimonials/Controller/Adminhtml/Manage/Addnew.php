<?php
 
namespace Sparsh\Testimonials\Controller\Adminhtml\Manage;

/**
 * Class Addnew
 * @package Sparsh\Testimonials\Controller\Adminhtml\Manage
 */
class Addnew extends \Magento\Backend\App\Action
{
    /**
     * Addnew constructor.
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\View\Result\PageFactory $resultPageFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * @return \Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\ResultInterface|\Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->getConfig()->getTitle()
            ->set(__('Add New Testimonial'));
        $resultPage->setActiveMenu('Sparsh_Testimonials::testimonials_manage');
        return $resultPage;
    }
}
