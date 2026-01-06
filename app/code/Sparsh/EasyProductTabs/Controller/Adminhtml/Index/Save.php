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

use Sparsh\EasyProductTabs\Model\ProductTabs;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Serialize\SerializerInterface;

/**
 * Class Save
 *
 * @category Sparsh
 * @package   Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
class Save extends \Magento\Backend\App\Action
{
    /**
     * @var ProductTabs
     */
    protected $model;

    /**
     * @var SerializerInterface
     */
    private $serializer;

    /**
     * Save constructor.
     * @param Context $context
     * @param ProductTabs $model
     * @param SerializerInterface $serializer
     */
    public function __construct(
        Context $context,
        ProductTabs $model,
        SerializerInterface $serializer
    ) {
        $this->model = $model;
        $this->serializer = $serializer;
        parent::__construct($context);
    }

    /**
     * @return mixed
     * @throws \Exception
     */
    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($data) {
            if (isset($data['rule'])) {
                $data['conditions'] = $data['rule']['conditions'];
                unset($data['rule']);
            }
            unset($data['conditions_serialized']);
            unset($data['actions_serialized']);
            $data['condition'] = $this->serializer->serialize($data);
            $this->model->loadPost($data);

            try {
                $this->model->setData($data)->save();
                $this->messageManager->addSuccess(__('Product tabs are saved successfully.'));
                if ($this->getRequest()->getParam('back')) {
                    if (!empty($data['tab_id'])) {
                        return $resultRedirect->setPath(
                            '*/*/edit',
                            ['id' => $data['tab_id'],
                                '_current' => true]
                        );
                    } else {
                        return $resultRedirect->setPath(
                            '*/*/edit',
                            ['_current' => true]
                        );
                    }
                }
                return $resultRedirect->setPath('*/*/');

            } catch (\Exception $e) {
                $this->messageManager->addException($e, __('Something went wrong while saving the Tab.'));
                $this->messageManager->addException($e, $e->getMessage());
            }

            if (!empty($data['tab_id'])) {
                return $resultRedirect->setPath('*/*/edit', ['id' => $data['tab_id']]);
            } else {
                return $resultRedirect->setPath('*/*/edit');
            }
        }
        return $resultRedirect->setPath('*/*/');
    }
}
