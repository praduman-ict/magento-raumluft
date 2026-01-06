<?php
namespace Zentralweb\Console\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Captcha\Observer\CaptchaStringResolver;
use PHP_CodeSniffer\Tokenizers\PHP;

class MyObserver implements ObserverInterface
{
    protected $_order;
    public function __construct(
        \Magento\Sales\Api\Data\OrderInterface $order
    ) {
        $this->_order = $order;
    }

    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $fileSystem = $objectManager->create('\Magento\Framework\Filesystem');
        $tmp_path  = $fileSystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::TMP)->getAbsolutePath();
		
		$api_user = $objectManager->create('Magento\Framework\App\Config\ScopeConfigInterface')->getValue('settings/general/api_user');
		$api_password = $objectManager->create('Magento\Framework\App\Config\ScopeConfigInterface')->getValue('settings/general/api_password');

		$orderids = array(); //$observer->getEvent()->getOrderIds();
		
		$order = $observer->getEvent()->getOrder();
		$orderId = $order->getId();
		$orderids[] = $orderId;

        foreach($orderids as $orderid) {
            $order = $this->_order->load($orderid);
			if ($order != null) {			
				$total = $order->getData();
				$total['items'] = [];
				$all_visible_items = $order->getAllVisibleItems();
				foreach ($all_visible_items as $item) {
					$array_item = $item->toArray();
					$total['items'][] = $array_item;
				}
				if (empty($total['items'])){
					continue;
				}

				$post_data = json_encode(["username"=>$api_user,'password'=>$api_password]);
				$response = $this->CallAPI('token', 'POST', '', $post_data);
				$data = $response['data'];
				$data = json_decode($data);

				if (isset($data->status) && $data->status == true){
					$token = $data->data->token;
					if (isset($total['customer_id']) && $total['customer_id'] > 0){
					    $this->sendCustomer($total['customer_id'],$token);
					}
					
					foreach ($order->getAllVisibleItems() as $item) {
						if ($item->getData("product_type") == "configurable"){
							$child_product_id = $objectManager->create('Magento\Catalog\Model\Product')->getIdBySku($item->getData("sku"));
							$child_product = $objectManager->create('Magento\Catalog\Model\Product')->load($child_product_id);
							$total['items'][] = array('product_id'=>$child_product_id);
						}
					}

					foreach ($total['items'] as $product){
                        $product_id = $product['product_id'];
					    $this->sendProduct($product_id,$token);

					}
					
					$order_increment_id = $order->getData('increment_id');
					$response = $this->CallAPI('order', 'GET', $order_increment_id, '', $token);
					
					$post_order_obj = (object)[];
					$post_order_obj->status = $order->getData('status'); 
					$post_order_obj->base_currency_code = $order->getData('base_currency_code');
					$post_order_obj->base_discount_amount = $order->getData('base_discount_amount');
					$post_order_obj->base_discount_canceled = $order->getData('base_discount_canceled');
					$post_order_obj->base_grand_total = $order->getData('base_grand_total');
					$post_order_obj->base_discount_tax_compensation_amount = $order->getData('base_discount_tax_compensation_amount');
					$post_order_obj->base_shipping_amount = $order->getData('base_shipping_amount');
					$post_order_obj->base_shipping_canceled = $order->getData('base_shipping_canceled');
					$post_order_obj->base_shipping_discount_amount = $order->getData('base_shipping_discount_amount');
					$post_order_obj->base_shipping_incl_tax = $order->getData('base_shipping_incl_tax');
					$post_order_obj->base_shipping_tax_amount = $order->getData('base_shipping_tax_amount');
					
					$post_order_obj->base_subtotal = $order->getData('base_subtotal');
					$post_order_obj->base_subtotal_canceled = $order->getData('base_subtotal_canceled');
					$post_order_obj->base_subtotal_incl_tax = $order->getData('base_subtotal_incl_tax');
					$post_order_obj->base_tax_amount = $order->getData('base_tax_amount');
					$post_order_obj->base_tax_canceled = $order->getData('base_tax_canceled');
					$post_order_obj->base_total_canceled = $order->getData('base_total_canceled');
					$post_order_obj->base_total_due = $order->getData('base_total_due');
					$post_order_obj->base_to_global_rate = $order->getData('base_to_global_rate');
					$post_order_obj->base_to_order_rate = $order->getData('base_to_order_rate');
					$post_order_obj->billing_address_id = $order->getData('billing_address_id');

					$post_order_obj->created_at = $order->getData('created_at');
					$post_order_obj->customer_email = $order->getData('customer_email');
					$post_order_obj->customer_firstname = $order->getData('customer_firstname');
					$post_order_obj->customer_gender = $order->getData('customer_gender');
					$post_order_obj->customer_group_id = $order->getData('customer_group_id');
					$post_order_obj->customer_id = $order->getData('customer_id');
					$post_order_obj->customer_is_guest = $order->getData('customer_is_guest');
					$post_order_obj->customer_lastname = $order->getData('customer_lastname');
					$post_order_obj->customer_note_notify = $order->getData('customer_note_notify');
					$post_order_obj->customer_prefix = $order->getData('customer_prefix');
					$post_order_obj->discount_amount = $order->getData('discount_amount');
					$post_order_obj->discount_canceled = $order->getData('discount_canceled');
					
					$post_order_obj->email_sent = $order->getData('email_sent');
					$post_order_obj->entity_id = $order->getData('entity_id');
					$post_order_obj->global_currency_code = $order->getData('global_currency_code');
					$post_order_obj->grand_total = $order->getData('grand_total');
					$post_order_obj->discount_tax_compensation_amount = $order->getData('discount_tax_compensation_amount');
					$post_order_obj->increment_id = $order->getData('increment_id');
					$post_order_obj->is_virtual = $order->getData('is_virtual ');
					$post_order_obj->order_currency_code = $order->getData('order_currency_code');
					$post_order_obj->protect_code = $order->getData('protect_code');
					$post_order_obj->quote_id = $order->getData('quote_id');
					$post_order_obj->remote_ip = $order->getData('remote_ip');
					$post_order_obj->shipping_amount = $order->getData('shipping_amount');
					$post_order_obj->shipping_canceled = $order->getData('shipping_canceled');

                   $post_order_obj->shipping_method = $order->getData('shipping_method');
					$post_order_obj->shipping_description = $order->getData('shipping_description');
					$post_order_obj->shipping_discount_amount = $order->getData('shipping_discount_amount');
					$post_order_obj->shipping_discount_tax_compensation_amount = $order->getData('shipping_discount_tax_compensation_amount');
					$post_order_obj->shipping_incl_tax = $order->getData('shipping_incl_tax');
					$post_order_obj->shipping_tax_amount = $order->getData('shipping_tax_amount');
					$post_order_obj->state = $order->getData('state');
					$post_order_obj->store_currency_code = $order->getData('store_currency_code');
					$post_order_obj->store_id = $order->getData('store_id');
					$post_order_obj->store_name = $order->getData('store_name');
					$post_order_obj->store_to_base_rate = $order->getData('store_to_base_rate');
					$post_order_obj->store_to_order_rate = $order->getData('store_to_order_rate');

					$post_order_obj->subtotal = $order->getData('subtotal');
					$post_order_obj->subtotal_canceled = $order->getData('subtotal_canceled');
					$post_order_obj->subtotal_incl_tax = $order->getData('subtotal_incl_tax');
					$post_order_obj->tax_amount = $order->getData('tax_amount');
					$post_order_obj->tax_canceled = $order->getData('tax_canceled');
					$post_order_obj->total_canceled = $order->getData('total_canceled');
					$post_order_obj->total_due = $order->getData('total_due');
					$post_order_obj->total_item_count = $order->getData('total_item_count');
					$post_order_obj->total_qty_ordered = $order->getData('total_qty_ordered');
					$post_order_obj->total_paid = ($order->getData('total_paid') ? $order->getData('total_paid') : "");
					$post_order_obj->updated_at = $order->getData('updated_at');
					$post_order_obj->weight = $order->getData('weight');

					$post_order_obj->items = [];									
					foreach ($order->getAllVisibleItems() as $item) {
						$item_product_obj = $objectManager->create('Magento\Catalog\Model\Product')->load($item->getData('product_id'));
						$item_object = (object) $item->getData();
						$store = $objectManager->get('Magento\Store\Model\StoreManagerInterface')->getStore();
						$item_object->base_image = $store->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . 'catalog/product' . $item_product_obj->getImage();
						$item_object->url_key = $item_product_obj->getData("url_key");
						$item_object->delivery_time = $item_product_obj->getData("zw_lieferung_erika");
						$item_object->delivery_time = preg_replace("/[^0-9]/", '', $item_object->delivery_time);
						$item_object->related_products = [];
						foreach ($item_product_obj->getRelatedProductIds() as $related_product){
							$related_sku = $objectManager->create('Magento\Catalog\Model\Product')->load($related_product)->getSku();
							$item_object->related_products[]  = ['product_id'=>$related_product,'sku'=>$related_sku];						
						}					


						if ($item->getData("product_type") == "configurable"){
							$sku = $item->getData("sku"); 
							
							$child_product_id = $objectManager->create('Magento\Catalog\Model\Product')->getIdBySku($sku);
							$child_product = $objectManager->create('Magento\Catalog\Model\Product')->load($child_product_id);
							$child_delivery = $child_product->getData("zw_lieferung_erika");
							if (isset($child_delivery) && !empty($child_delivery)){
								$child_delivery = preg_replace("/[^0-9]/", '', $child_delivery);
								$item_object->delivery_time = $child_delivery;
							}
						}
						$post_order_obj->items[] = $item_object;						
					}
					
					
					if ($order->getBillingAddress() != null){
						$billingAddress  = (object) $order->getBillingAddress()->toArray();
						$post_order_obj->billing_address = $billingAddress;
					}
					
					if ($order->getShippingAddress() != null){
						$shippingAddress = (object) $order->getShippingAddress()->toArray();
						$post_order_obj->shipping_address = $shippingAddress;
					}
					
					if ($order->getPayment() != null){
						$payment = (object) $order->getPayment()->toArray();
						$post_order_obj->payment = $payment;
					}


					$post_order_obj->histories = [];
					foreach ($order->getStatusHistories() as $order_history){
						$post_order_obj->histories[] = $order_history->getData();
					}
					
					$POST_DATA = json_encode($post_order_obj);
					$response = $this->CallAPI('order', 'POST', '', $POST_DATA, $token);
					
					/*$rand_name =  rand(1, 100000000);
					$var = print_r($post_order_obj, true);
					file_put_contents($tmp_path."/". $rand_name . '.log', date('Y-m-d H:i:s') . ': ' . $var . "\n", FILE_APPEND | LOCK_EX);
					
					if (isset($response['data'])){
						$data = $response['data'];
						$data = json_decode($data);
						$var = print_r($data, true);
						file_put_contents($tmp_path."/". $rand_name . '_response.log', date('Y-m-d H:i:s') . ': ' . $var . "\n", FILE_APPEND | LOCK_EX);
					}					
					if (isset($response['error'])){
						$data = $response['error'];
						$data = json_decode($data);
						$var = print_r($data, true);
						file_put_contents($tmp_path."/". $rand_name . '_error_response.log', date('Y-m-d H:i:s') . ': ' . $var . "\n", FILE_APPEND | LOCK_EX);
					}	*/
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

    protected function sendCustomer($customer_id,$token){
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $fileSystem = $objectManager->create('\Magento\Framework\Filesystem');
        $tmp_path  = $fileSystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::TMP)->getAbsolutePath();

        $response = $this->CallAPI('customer', 'GET', $customer_id, '', $token);
        $data = $response['data'];
        $data = json_decode($data);
        if (isset($data->status) && $data->status == true) {
            if (!isset($data->data)){
                $post_customer_obj =  (object)[];
                $customer_obj = $objectManager->create('Magento\Customer\Api\CustomerRepositoryInterface')->getById($customer_id);

                $post_customer_obj->id = $customer_obj->getId();
                $post_customer_obj->group_id = $customer_obj->getGroupId();
                $post_customer_obj->default_billing = $customer_obj->getDefaultBilling();
                $post_customer_obj->default_shipping = $customer_obj->getDefaultShipping();
                $post_customer_obj->created_at = $customer_obj->getCreatedAt();
                $post_customer_obj->updated_at = $customer_obj->getUpdatedAt();
                $post_customer_obj->created_in = $customer_obj->getCreatedIn();
                $post_customer_obj->email = $customer_obj->getEmail();
                $post_customer_obj->firstname = $customer_obj->getFirstname();
                $post_customer_obj->lastname = $customer_obj->getLastname();
                $post_customer_obj->prefix = $customer_obj->getPrefix();
                $post_customer_obj->gender = $customer_obj->getGender();
                $post_customer_obj->store_id = $customer_obj->getStoreId();
                $post_customer_obj->website_id = $customer_obj->getWebsiteId();
                $post_customer_obj->addresses = [];


                foreach ($customer_obj->getAddresses() as $adress){
                    $adress_obj = (object)[];
                    $adress_obj->id = $adress->getId();
                    $adress_obj->customer_id = $adress->getCustomerId();
                    $adress_obj->region_id = $adress->getRegionId();
                    $adress_obj->country_id = $adress->getCountryId();
                    $adress_obj->company = $adress->getCompany();
                    $adress_obj->telephone = $adress->getTelephone();
                    $adress_obj->postcode = $adress->getPostcode();
                    $adress_obj->firstname = $adress->getFirstname();
                    $adress_obj->lastname = $adress->getLastname();
                    $adress_obj->prefix = $adress->getPrefix();
                    $adress_obj->street = $adress->getStreet();
                    $adress_obj->region = (object)[];
                    if ($adress->getRegion() != null){
                        if (is_object($adress->getRegion())){
                            $adress_obj->region->region_code = $adress->getRegion()->getRegionCode();
                            $adress_obj->region->region = $adress->getRegion()->getRegion();
                            $adress_obj->region->region_id = $adress->getRegion()->getRegionId();
                        }
                        else{
                            $adress_obj->region->region_code = $adress->getRegionCode();
                            $adress_obj->region->region = $adress->getRegion();
                            $adress_obj->region->region_id = $adress->getRegionId();
                        }
                    }
                    $post_customer_obj->addresses[] = $adress_obj;
                }


                $post_customer_obj->disable_auto_group_change = $customer_obj->getDisableAutoGroupChange();
                $post_customer_obj->custom_attributes = $customer_obj->getCustomAttributes();

                $POST_DATA = json_encode($post_customer_obj);
                $response = $this->CallAPI('customer', 'POST', '', $POST_DATA, $token);
            }
        }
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