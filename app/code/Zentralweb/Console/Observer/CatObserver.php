<?php
namespace Zentralweb\Console\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Captcha\Observer\CaptchaStringResolver;
use PHP_CodeSniffer\Tokenizers\PHP;

class CatObserver implements ObserverInterface
{
    protected $_category;
    public function __construct(
        \Magento\Catalog\Api\CategoryListInterface $category
    ) {
        $this->_category = $category;
    }

    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $fileSystem = $objectManager->create('\Magento\Framework\Filesystem');
        $tmp_path  = $fileSystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::TMP)->getAbsolutePath();
		
		$api_user = $objectManager->create('Magento\Framework\App\Config\ScopeConfigInterface')->getValue('settings/general/api_user');
		$api_password = $objectManager->create('Magento\Framework\App\Config\ScopeConfigInterface')->getValue('settings/general/api_password');


		$event = $observer->getEvent();
		if($event) {
            $category = $event->getCategory();
            if($category) {
                $category_id = $category->getId();
                if (isset($category_id) && !empty($category_id)) {

                    $post_data = json_encode(["username"=>$api_user,'password'=>$api_password]);
                    $response = $this->CallAPI('token', 'POST', '', $post_data);
                    $data = $response['data'];
                    $data = json_decode($data);

                    if (isset($data->status) && $data->status == true) {
                        $token = $data->data->token;
                        $this->sendCategory($category_id, $token);
                    }
                }
            }
        }
    }

    protected function sendCategory($category_id,$token){
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $fileSystem = $objectManager->create('\Magento\Framework\Filesystem');
        $tmp_path  = $fileSystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::TMP)->getAbsolutePath();

        $category_obj = $objectManager->create('Magento\Catalog\Model\Category')->load($category_id);
        $post_category = (object)[];
        $post_category->id = $category_obj->getId();
        $post_category->parent_id = $category_obj->getData('parent_id');
        $post_category->name = $category_obj->getData('name');
        $post_category->is_active = $category_obj->getData('is_active');
        $post_category->position = $category_obj->getData('position');
        $post_category->level = $category_obj->getData('level');
        $post_category->created_at = $category_obj->getData('created_at');
        $post_category->updated_at = $category_obj->getData('updated_at');
        $post_category->path = $category_obj->getData('path');
        $post_category->include_in_menu = $category_obj->getData('include_in_menu');
        $post_category->available_sort_by = $category_obj->getAvailableSortBy();
        $post_category->children = $category_obj->getChildren();

        $specificAttributes = $category_obj->getAttributes();
        foreach ($specificAttributes as $attribute) {
            $code = $attribute->getAttributeCode();
            $store = $objectManager->get('Magento\Store\Model\StoreManagerInterface')->getStore();

            if($attribute->getFrontendLabel() == "Custom Layout Update") {
                continue;
            }

            $value = $attribute->getSource()->getOptionText($attribute->getFrontendLabel());
            if (empty($value)){
                $value = $category_obj->getResource()->getAttribute($code)->setStoreId($store->getId())->getFrontend()->getValue($category_obj);
            }

            if (is_object($value)){
                $array =  (array) $value;
                $value  = array_values($array)[0];
            }

            if(is_array($value)){
                if (!empty($value)){$value  = array_values($value)[0];}
                else{$value = "";}
            }
            if(is_array($value)){
                if (!empty($value)){$value  = array_values($value)[0];}
                else{$value = "";}
            }
            if (is_null($value)){$value = "";}

            if (!isset($post_category->$code) || empty($post_category->$code)){
                if (!is_null($code) && !empty($code)){
                    $post_category->$code = $value;
                }
            }
        }

        $storeManager = $objectManager->get('Magento\Store\Model\StoreManagerInterface');
        $allStores = $storeManager->getStores($withDefault = false);

        if (count($allStores) > 1){
            foreach($allStores as $num=>$store){
                $store_cat = $objectManager->create('Magento\Catalog\Model\Category')->setStoreId($store->getId())->load($category_id);
                $post_category->stores_data[$num]['store_id'] = $store->getData('store_id');
                $post_category->stores_data[$num]['name'] = $store_cat->getData('name');
            }
        }

        $POST_DATA = json_encode($post_category);
        $response = $this->CallAPI('category', 'POST', '', $POST_DATA, $token);
    }


    protected function CallAPI($method, $data_method, $item_id = '', $data = false, $token = '')
    {
        $curl = curl_init();

        //$url = 'http://magetools:81/public/eapi/';
        //$url = 'http://magetools:81/eapi/';
        //$url = 'https://travsim.redfashion.de/eapi/';
		$objectManager = \Magento\Framework\App\ObjectManager::getInstance();
		$url = $objectManager->create('Magento\Framework\App\Config\ScopeConfigInterface')->getValue('settings/general/api_url');

        if ($data)
            $data = json_decode($data, true);

        switch ($data_method)
        {
            case "POST":
                curl_setopt($curl, CURLOPT_POST, 1);

                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode ($data) );
                break;
            case "PUT":
                curl_setopt($curl, CURLOPT_POST, 1);

                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode ($data));
                break;
            default:
                if ($item_id){
                    $url = $url . $item_id;
                }
        }

        // Token Authentication
        if($token){
            $header = array();
            $header[] = 'Authorization: Token token="'.$token.'"';
            curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
        }

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLINFO_HEADER_OUT, 1);

        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, strtoupper($data_method.$method) );

        $result = curl_exec($curl);

        $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $fileSystem = $objectManager->create('\Magento\Framework\Filesystem');
        $tmp_path  = $fileSystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::TMP)->getAbsolutePath();
        $var = print_r($result, true);
        file_put_contents($tmp_path.'/start_log.log', date('Y-m-d H:i:s').' - '.$data_method.' - '.$method . ': ' . $var . "\n", FILE_APPEND | LOCK_EX);


        return array(
            'code' => $code,
            'data' => $result
        );
    }

}