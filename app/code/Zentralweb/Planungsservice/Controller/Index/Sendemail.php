<?php
namespace Zentralweb\Planungsservice\Controller\Index;
use Magento\Framework\App\Filesystem\DirectoryList as DirectoryList;
class Sendemail extends \Magento\Framework\App\Action\Action
{
    protected $_filesystem;
    /**
     * @var \Magento\Framework\View\Result\PageFactory
     */
    protected $resultPageFactory;
    /**
     * @param \Magento\Framework\App\Action\Context $context
     * @param \Magento\Framework\View\Result\PageFactory resultPageFactory
     */
    public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory,
        \Magento\Framework\Filesystem $fileSystem
    )
    {
        $this->_filesystem = $fileSystem;
        $this->resultPageFactory = $resultPageFactory;
        parent::__construct($context);
    }
    /**
     * Default customer account page
     *
     * @return void
     */
    public function execute()
    {   

         // --- Initialize logger ---
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/planungsservice-recaptcha.log');
        $logger = new \Zend_Log();
        $logger->addWriter($writer);
        $logger->info('Sendemail controller called');

        // --- reCAPTCHA v3 validation ---
        $recaptchaSecret = '6LfUykUdAAAAAPp11ZwOgBGE2CRcXHtD9xvi-7X4'; // replace with your secret key
        $recaptchaResponse = $this->getRequest()->getPost('g-recaptcha-response');

        $logger->info('reCAPTCHA token: ' . $recaptchaResponse);

        if (!$recaptchaResponse) {
            $logger->info('reCAPTCHA token missing');
            $this->messageManager->addErrorMessage(__('reCAPTCHA token missing.'));
            return $this->resultRedirectFactory->create()->setPath($this->_redirect->getRefererUrl());
        }

        $recaptchaUrl = 'https://www.google.com/recaptcha/api/siteverify';
        $response = file_get_contents($recaptchaUrl . '?secret=' . $recaptchaSecret . '&response=' . $recaptchaResponse);
        $responseKeys = json_decode($response, true);

        $logger->info('reCAPTCHA response: ' . print_r($responseKeys, true));

        if (!isset($responseKeys['success']) || !$responseKeys['success'] || (isset($responseKeys['score']) && $responseKeys['score'] < 0.5)) {
            $logger->info('reCAPTCHA validation failed');
            $this->messageManager->addErrorMessage(__('reCAPTCHA validation failed. Please try again.'));
            return $this->resultRedirectFactory->create()->setPath($this->_redirect->getRefererUrl());
        }

        $logger->info('reCAPTCHA validated successfully');


        //echo '<pre>',print_r($_FILES,1),'</pre>';
        $file_names = array('raumplan','raumplan2','raumplan3','raumplan4','raumplan5');
        $data = array('name' => 'Foo');
        $i=1;
        foreach ($file_names as $file) {
            if ($_FILES[$file]['name']) {
                try {
                    // init uploader model.
                    $uploader = $this->_objectManager->create(
                        'Magento\MediaStorage\Model\File\Uploader',
                        ['fileId' => $file]
                    );
                    $uploader->setAllowedExtensions(['jpg', 'jpeg', 'gif', 'png', 'bmp', 'pdf', 'csv','doc','docx','rtf','txt',
                                                    'xml','xls','xlsx','tif']);
                    $uploader->setAllowRenameFiles(true);
                    $uploader->setFilesDispersion(true);
                    // get media directory
                    $mediaDirectory = $this->_filesystem->getDirectoryRead(DirectoryList::MEDIA);
                    // save the image to media directory
                    $result = $uploader->save($mediaDirectory->getAbsolutePath());
                    $real_path = $result['path'].$result['file'];
                    $real_path = str_replace("//",'/',$real_path);
                    if (file_exists($real_path)) {
                        $image_string = base64_encode(file_get_contents($real_path));
                        $data['file'.$i] = $image_string;
                        $data['origfilename'.$i] = $_FILES[$file]['name'];
                    }
                } catch (Exception $e) {
                    \Zend_Debug::dump($e->getMessage());
                }
            }
            $i++;
        }


        if(isset($_POST['form_key'])) {
            unset($_POST['form_key']);
        }

        if (isset($_POST['g-recaptcha-response'])) {
            unset($_POST['g-recaptcha-response']);
        }if (isset($_POST['g-recaptcha-response'])) {
            unset($_POST['g-recaptcha-response']);
        }
        $data['data'] = json_encode($_POST);

        /*echo '<pre>',print_r($data,1),'</pre>';*/
        $ch = curl_init();
        //curl_setopt($ch, CURLOPT_URL, 'https://raumluft-shop.de/webservice/api/sendemail');
        curl_setopt($ch, CURLOPT_URL, 'https://webservice.raumluft-shop.de/api/sendemail');

        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        $content  = curl_exec($ch);
        /*var_dump($content);
        die;*/
        return $this->resultPageFactory->create();
    }
}
?>