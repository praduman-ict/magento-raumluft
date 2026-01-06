<?php
namespace Zentralweb\Console\Consolecommand;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\Module\ModuleListInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Exception\StateException;


class Syncproducts extends Command
{
    private $moduleList;
    private $_productRepository;
    protected $appState;

    public function __construct(\Magento\Framework\App\State $appState,
                                \Magento\Catalog\Model\ProductRepository $productRepository,
                                \Magento\Framework\Api\SearchCriteriaInterface $criteria,
                                \Magento\Framework\Api\Search\FilterGroup $filterGroup,
                                \Magento\Framework\Api\FilterBuilder $filterBuilder,
                                \Magento\Catalog\Model\Product\Attribute\Source\Status $productStatus,
                                \Magento\Catalog\Model\Category $categoryRepository,
                                \Magento\Catalog\Model\Product\Visibility $productVisibility)
    {
        $this->productRepository = $productRepository;
        $this->categoryRepository = $categoryRepository;
        $this->searchCriteria = $criteria;
        $this->filterGroup = $filterGroup;
        $this->filterBuilder = $filterBuilder;
        $this->productStatus = $productStatus;
        $this->productVisibility = $productVisibility;
        parent::__construct();
    }

    protected function configure()
    {
		//$commandoptions = [new InputOption(self::CUSTOMERNAME, null, InputOption::VALUE_REQUIRED, 'id')];
        $this->setName('zentralweb:syncproducts');
        $this->setDescription('Sync all products');
		//$this->setDefinition($commandoptions);

        parent::configure();
    }
    
	protected function execute(InputInterface $input, OutputInterface $output)
    {
		$objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $fileSystem = $objectManager->create('\Magento\Framework\Filesystem');
        $tmp_path  = $fileSystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::TMP)->getAbsolutePath();
		
		$api_user = $objectManager->create('Magento\Framework\App\Config\ScopeConfigInterface')->getValue('settings/general/api_user');
		$api_password = $objectManager->create('Magento\Framework\App\Config\ScopeConfigInterface')->getValue('settings/general/api_password');


		$productCollection = $objectManager->create('Magento\Catalog\Model\ResourceModel\Product\Collection'); 
		$collection = $productCollection->addAttributeToSelect('*')->load();

		foreach ($collection as $product){
			if($product) {
				$product_id = $product->getId();
				if($product_id) {
					$post_data = json_encode(["username" => $api_user, 'password' => $api_password]);
					$response = $this->CallAPI('token', 'POST', '', $post_data);
					$data = $response['data'];
					$data = json_decode($data);

					if (isset($data->status) && $data->status == true) {
						$token = $data->data->token;
						$this->sendProduct($product_id, $token);
						echo "Send product - ".$product_id . PHP_EOL;
					}
				}
			}
		}  

		die;
    }
	
    protected function sendProduct($product_id,$token){
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $fileSystem = $objectManager->create('\Magento\Framework\Filesystem');
        $tmp_path  = $fileSystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::TMP)->getAbsolutePath();

        $product_obj = $objectManager->create('Magento\Catalog\Model\Product')->load($product_id);

        $sku = $product_obj->getData('sku');
        $response = $this->CallAPI('product', 'GET', urlencode($sku), '', $token);
        $data = $response['data'];
        $data = json_decode($data);
        if (isset($data->status) && $data->status == true) {
            if (!isset($data->data)){
                $post_product_obj = (object)[];
                $post_product_obj->id = $product_id;
                $post_product_obj->sku = $product_obj->getData('sku');
                $post_product_obj->name = $product_obj->getData('name');
                $post_product_obj->attribute_set_id = $product_obj->getData('attribute_set_id');
                $post_product_obj->price = $product_obj->getData('price');
                $post_product_obj->status = $product_obj->getData('status');
                $post_product_obj->visibility = $product_obj->getData('visibility');
                $post_product_obj->type_id = $product_obj->getData('type_id');
                $post_product_obj->created_at = $product_obj->getData('created_at');
                $post_product_obj->updated_at = $product_obj->getData('updated_at');

                $post_product_obj->product_links = [];
                $productLinks = $product_obj->getProductLinks();
                foreach ($productLinks  as  $productLink) {
                    $post_product_obj->product_links[] = $productLink->getData();
                }
                $post_product_obj->options = $product_obj->getData('options');

                $media_gallery_entries = $product_obj->getMediaGalleryEntries();
                $post_product_obj->media_gallery_entries = [];
                if (isset($media_gallery_entries) && is_array($media_gallery_entries)){
                    foreach ($media_gallery_entries as $media_gallery_entrie){
                        $media_gallery_entrie_obj = (object)[];
                        $media_gallery_entrie_obj->id = $media_gallery_entrie->getData('id');
                        $media_gallery_entrie_obj->media_type = $media_gallery_entrie->getData('media_type');
                        $media_gallery_entrie_obj->label = $media_gallery_entrie->getData('label');
                        $media_gallery_entrie_obj->position = $media_gallery_entrie->getData('position');
                        $media_gallery_entrie_obj->disabled = $media_gallery_entrie->getData('disabled');
                        $media_gallery_entrie_obj->file = $media_gallery_entrie->getData('file');
                        $media_gallery_entrie_obj->types = [];
                        $media_gallery_entrie_types = $media_gallery_entrie->getData('types');
                        foreach ($media_gallery_entrie_types as $media_gallery_entrie_type){
                            $media_gallery_entrie_obj->types[] = $media_gallery_entrie_type;
                        }
                        $post_product_obj->media_gallery_entries[] = $media_gallery_entrie_obj;
                    }
                }

                $post_product_obj->tier_prices = [];
                $tier_price = $product_obj->getTierPrice();
                foreach($tier_price as $price){
                    $price_obj = (object)[];
                    if (is_array($price)){
                        $price_obj->qty = $price['price_qty'];
                        $price_obj->value = $price['price'];
                        $price_obj->customer_group_id = $price['cust_group'];
                    }
                    else{
                        $price_obj->qty = $price->getQty();
                        $price_obj->value = $price->getValue();
                        $price_obj->customer_group_id = $price->getCustomerGroupId();
                    }
                    $post_product_obj->tier_prices[] = $price_obj;
                }

                $post_product_obj->description = $product_obj->getData('description');
                $store = $objectManager->get('Magento\Store\Model\StoreManagerInterface')->getStore();
                $post_product_obj->base_image = $store->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . 'catalog/product' . $product_obj->getImage();
                $post_product_obj->image = $product_obj->getData('image');
                $post_product_obj->small_image = $product_obj->getData('small_image');
                $post_product_obj->thumbnail = $product_obj->getData('thumbnail');
                $post_product_obj->category_ids = $product_obj->getData('category_ids');

                if(!empty($post_product_obj->category_ids)) {
                    foreach ($post_product_obj->category_ids as $category_id) {
                        $this->sendCategory($category_id,$token);
                    }
                }


                $post_product_obj->options_container = $product_obj->getData('options_container');
                $post_product_obj->required_options = $product_obj->getData('required_options');
                $post_product_obj->has_options = $product_obj->getData('has_options');
                $post_product_obj->msrp_display_actual_price_type = $product_obj->getMsrp();
                $post_product_obj->url_key = $product_obj->getUrlKey();
                $post_product_obj->tax_class_id = $product_obj->getData('tax_class_id');

                $extenstion_obj = (object)[];
                $stok_item_obj = (object)[];
                $stockItem = $objectManager->get('Magento\CatalogInventory\Api\StockRegistryInterface')->getStockItem($product_id);

                $stok_item_obj->item_id = $stockItem->getData('item_id');
                $stok_item_obj->product_id = $stockItem->getData('product_id');
                $stok_item_obj->qty = $stockItem->getData('qty');
                $stok_item_obj->is_in_stock = $stockItem->getData('is_in_stock');
                $stok_item_obj->is_qty_decimal = $stockItem->getData('is_qty_decimal');


                $stok_item_obj->show_default_notification_message = $stockItem->getData('show_default_notification_message');
                $stok_item_obj->use_config_min_qty = $stockItem->getData('use_config_min_qty');
                $stok_item_obj->min_qty = $stockItem->getData('min_qty');
                $stok_item_obj->use_config_min_sale_qty = $stockItem->getData('use_config_min_sale_qty');
                $stok_item_obj->min_sale_qty = $stockItem->getData('min_sale_qty');

                $stok_item_obj->use_config_max_sale_qty = $stockItem->getData('use_config_max_sale_qty');
                $stok_item_obj->max_sale_qty = $stockItem->getData('max_sale_qty');
                $stok_item_obj->use_config_backorders = $stockItem->getData('use_config_backorders');
                $stok_item_obj->backorders = $stockItem->getData('backorders');
                $stok_item_obj->use_config_notify_stock_qty = $stockItem->getData('use_config_notify_stock_qty');

                $stok_item_obj->notify_stock_qty = $stockItem->getData('notify_stock_qty');
                $stok_item_obj->use_config_qty_increments = $stockItem->getData('use_config_qty_increments');
                $stok_item_obj->qty_increments = $stockItem->getData('qty_increments');
                $stok_item_obj->use_config_enable_qty_inc = $stockItem->getData('use_config_enable_qty_inc');
                $stok_item_obj->enable_qty_increments = $stockItem->getData('enable_qty_increments');

                $stok_item_obj->use_config_manage_stock = $stockItem->getData('use_config_manage_stock');
                $stok_item_obj->manage_stock = $stockItem->getData('manage_stock');
                $stok_item_obj->low_stock_date = $stockItem->getData('low_stock_date');
                $stok_item_obj->is_decimal_divided = $stockItem->getData('is_decimal_divided');
                $stok_item_obj->stock_status_changed_auto = $stockItem->getData('stock_status_changed_auto');

                $extenstion_obj->stock_item = $stok_item_obj;
                $post_product_obj->extension_attributes = $extenstion_obj;

                foreach ($product_obj->getCustomAttributes() as $customAttribute) {
                    $firstProp = current( (Array)$customAttribute);
                    $attribute_code = $firstProp['attribute_code'];
                    $value = $firstProp['value'];
                    $post_product_obj->$attribute_code = $value;
                }

                $specificAttributes = $product_obj->getAttributes();
                foreach ($specificAttributes as $attribute) {
                    $code = $attribute->getAttributeCode();
                    $store = $objectManager->get('Magento\Store\Model\StoreManagerInterface')->getStore();
                    if($attribute->getFrontendLabel() == "Custom Layout Update") {
                        continue;
                    }
                    $value = $attribute->getSource()->getOptionText($attribute->getFrontendLabel());
                    if (empty($value)){
                        $value = $product_obj->getResource()->getAttribute($code)->setStoreId($store->getId())->getFrontend()->getValue($product_obj);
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

                    if (!isset($post_product_obj->$code) || empty($post_product_obj->$code)){
                        if (!is_null($code) && !empty($code)){
                            $post_product_obj->$code = $value;
                        }
                    }
                }
                $post_product_obj->stores_data = [];
                $storeManager = $objectManager->get('Magento\Store\Model\StoreManagerInterface');
                $allStores = $storeManager->getStores($withDefault = false);

                if (count($allStores) > 1){
                    foreach($allStores as $num=>$store){
                        $product = $objectManager->create('Magento\Catalog\Model\Product')->setStoreId($store->getId())->load($post_product_obj->id);
                        $post_product_obj->stores_data[$num]['store_id'] = $store->getData('store_id');
                        $post_product_obj->stores_data[$num]['name'] = $product->getData('name');
                        $post_product_obj->stores_data[$num]['short_description'] = $product->getData('short_description');
                        $post_product_obj->stores_data[$num]['description'] = $product->getData('description');
                        $post_product_obj->stores_data[$num]['msrp'] = $product->getData('msrp');
                        $post_product_obj->stores_data[$num]['price'] = $product->getData('price');
                    }
                }

                $POST_DATA = json_encode($post_product_obj);
                $response = $this->CallAPI('product', 'POST', '', $POST_DATA, $token);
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
		$objectManager = \Magento\Framework\App\ObjectManager::getInstance();
		$url = $objectManager->create('Magento\Framework\App\Config\ScopeConfigInterface')->getValue('settings/general/api_url');

        //$url = 'https://travsim.redfashion.de/eapi/';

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

        return array(
            'code' => $code,
            'data' => $result
        );
    }
}