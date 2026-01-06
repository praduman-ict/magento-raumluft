<?php
/**
 * Created by PhpStorm.
 * User: ozzy
 * Date: 20.09.2018
 * Time: 14:50
 */

namespace Zentralweb\Console\Controller\Index;

class Index extends \Magento\Framework\App\Action\Action{
    protected $_filesystem;
    protected $_order;
    public function __construct(\Magento\Framework\App\Action\Context $context)
    {
        return parent::__construct($context);
    }

    public function execute(){

        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $fileSystem = $objectManager->create('\Magento\Framework\Filesystem');
        $tmp_path  = $fileSystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::TMP)->getAbsolutePath();


        $customer_id = 4;
        $customer_obj = $objectManager->create('Magento\Customer\Api\CustomerRepositoryInterface')->getById($customer_id);

        $new_id = $customer_obj->getId();
        var_dump($new_id);
        die;

        $order_object = $objectManager->create('\Magento\Sales\Api\Data\OrderInterface');
        $order = $order_object->load(6973);
        if ($order != null) {
                $total = $order->getData();
                $total['items'] = [];
                foreach ($order->getAllVisibleItems() as $num=>$item) {
                    $array_item = $item->toArray();
                    $total['items'][$num] = $array_item;
                }

                $post_data = json_encode(["username"=>'test','password'=>'123456']);
                $response = $this->CallAPI('token', 'POST', '', $post_data);
                $data = $response['data'];
                $data = json_decode($data);

                if (isset($data->status) && $data->status == true){
                    $token = $data->data->token;
                    if (isset($total['customer_id']) && $total['customer_id'] > 0){
                        $customer_id = $total['customer_id'];
                        $response = $this->CallAPI('customer', 'GET', $customer_id, '', $token);
                        $data = $response['data'];
                        $data = json_decode($data);

                        if (isset($data->status) && $data->status == true) {
                            if (!isset($data->data)){
                                $post_customer_obj =  (object)[];
                                $customer_obj = $objectManager->create('Magento\Customer\Api\CustomerRepositoryInterface')->getById($order->getCustomerId());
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
                                foreach ($customer_obj->getAddresses() as $num=>$adress){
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
                                    $adress_obj->region->region_code = $adress->getRegion()->getRegionCode();
                                    $adress_obj->region->region = $adress->getRegion()->getRegion();
                                    $adress_obj->region->region_id = $adress->getRegion()->getRegionId();
                                    $post_customer_obj->addresses[$num] = $adress_obj;
                                }
                                $post_customer_obj->disable_auto_group_change = $customer_obj->getDisableAutoGroupChange();
                                $post_customer_obj->custom_attributes = $customer_obj->getCustomAttributes();

                                $POST_DATA = json_encode($post_customer_obj);
                                $response = $this->CallAPI('customer', 'POST', '', $POST_DATA, $token);
                            }
                        }
                    }

                    foreach ($total['items'] as $product){
                        $product_id = $product['product_id'];
                        $product_obj = $objectManager->create('Magento\Catalog\Model\Product')->load($product_id);
                        $sku = $product_obj->getData('sku');
                        $response = $this->CallAPI('product', 'GET', $sku, '', $token);
                        $data = $response['data'];
                        $data = json_decode($data);
                        if (isset($data->status) && $data->status == true) {
                            if (2>1 || !isset($data->data)){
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
                                foreach ($productLinks  as  $num=>$productLink) {
                                    $post_product_obj->product_links[$num] = $productLink->getData();
                                }
                                $post_product_obj->options = $product_obj->getData('options');

                                $media_gallery_entries = $product_obj->getMediaGalleryEntries();
                                $post_product_obj->media_gallery_entries = [];
                                foreach ($media_gallery_entries as $num=>$media_gallery_entrie){
                                    $media_gallery_entrie_obj = (object)[];
                                    $media_gallery_entrie_obj->id = $media_gallery_entrie->getData('id');
                                    $media_gallery_entrie_obj->media_type = $media_gallery_entrie->getData('media_type');
                                    $media_gallery_entrie_obj->label = $media_gallery_entrie->getData('label');
                                    $media_gallery_entrie_obj->position = $media_gallery_entrie->getData('position');
                                    $media_gallery_entrie_obj->disabled = $media_gallery_entrie->getData('disabled');
                                    $media_gallery_entrie_obj->file = $media_gallery_entrie->getData('file');
                                    $media_gallery_entrie_obj->types = [];
                                    $media_gallery_entrie_types = $media_gallery_entrie->getData('types');
                                    foreach ($media_gallery_entrie_types as $num=>$media_gallery_entrie_type){
                                        $media_gallery_entrie_obj->types[$num] = $media_gallery_entrie_type;
                                    }
                                    $post_product_obj->media_gallery_entries[$num] = $media_gallery_entrie_obj;
                                }

                                $post_product_obj->tier_prices = [];
                                $tier_price = $product_obj->getTierPrice();
                                foreach($tier_price as $num=>$price){
                                    $price_obj = (object)[];
                                    $price_obj->qty = $price->getQty();
                                    $price_obj->qty = $price->getValue();
                                    $price_obj->qty = $price->getCustomerGroupId();
                                    $post_product_obj->tier_prices[$num] = $price_obj;
                                }
                                $post_product_obj->description = $product_obj->getData('description');
                                $post_product_obj->image = $product_obj->getData('image');
                                $post_product_obj->small_image = $product_obj->getData('small_image');
                                $post_product_obj->thumbnail = $product_obj->getData('thumbnail');
                                $post_product_obj->category_ids = $product_obj->getData('category_ids');

                                $post_product_obj->options_container = $product_obj->getData('options_container');
                                $post_product_obj->required_options = $product_obj->getData('required_options');
                                $post_product_obj->has_options = $product_obj->getData('has_options');
                                $post_product_obj->msrp_display_actual_price_type = $product_obj->getMsrp();
                                $post_product_obj->url_key = $product_obj->getUrlKey();
                                $post_product_obj->tax_class_id = $product_obj->getData('tax_class_id');

                                /*$post_product_obj->hideprice_action = $product_obj->getData('hideprice_action');
                                $post_product_obj->hideprice_message = $product_obj->getData('hideprice_message');
                                $post_product_obj->hideprice_customergroup = $product_obj->getData('hideprice_customergroup');
                                $post_product_obj->ean = $product_obj->getData('ean');
                                $post_product_obj->autor_regie = $product_obj->getData('autor_regie');
                                $post_product_obj->bibrabatt = $product_obj->getData('bibrabatt');
                                $post_product_obj->featured = $product_obj->getData('featured');
                                $post_product_obj->timershow = $product_obj->getData('timershow');
                                $post_product_obj->bestellnummer = $product_obj->getData('bestellnummer');
                                $post_product_obj->untertitel_ph = $product_obj->getData('untertitel_ph');
                                $post_product_obj->untertitel_vlb = $product_obj->getData('untertitel_vlb');
                                $post_product_obj->erscheinungstermin = $product_obj->getData('erscheinungstermin');
                                $post_product_obj->lieferstatus_jsw = $product_obj->getData('lieferstatus_jsw');
                                $post_product_obj->laufzeit_min = $product_obj->getData('laufzeit_min');
                                $post_product_obj->erschienen_bei = $product_obj->getData('erschienen_bei');
                                $post_product_obj->bibliothekspreis = $product_obj->getData('bibliothekspreis');
                                $post_product_obj->mitwirkende = $product_obj->getData('mitwirkende');
                                $post_product_obj->produktform_onix = $product_obj->getData('produktform_onix');
                                $post_product_obj->land_veroeff = $product_obj->getData('land_veroeff');
                                $post_product_obj->schlagworte = $product_obj->getData('schlagworte');
                                $post_product_obj->importquelle = $product_obj->getData('importquelle');
                                $post_product_obj->ersch_jahr = $product_obj->getData('ersch_jahr');
                                $post_product_obj->medienart = $product_obj->getData('medienart');
                                $post_product_obj->medienart = $product_obj->getData('medienart');
                                $post_product_obj->genre = $product_obj->getData('genre');
                                $post_product_obj->art = $product_obj->getData('art');
                                $post_product_obj->sprachfssg = $product_obj->getData('sprachfssg');
                                $post_product_obj->product_weight = $product_obj->getData('product_weight');*/

                                $extenstion_obj = (object)[];
                                $stok_item_obj = (object)[];
                                $stockItem = $product_obj->getExtensionAttributes()->getStockItem();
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
								
								$allStores = $objectManager->get('Magento\Store\Model\StoreManagerInterface'); 
								if (count($allStores) > 1){
									foreach($allStores as $num=>$store){
										var_dump('asd');
										die;
										$product = Mage::getModel('catalog/product')->setStoreId($store->getId())->load($post_product_obj->id);
										$post_product_obj->stores_data[$num]['store_id'] = $store->getData('store_id');
										$post_product_obj->stores_data[$num]['name'] = $product->getData('name');
										$post_product_obj->stores_data[$num]['short_description'] = $product->getData('short_description');
										$post_product_obj->stores_data[$num]['description'] = $product->getData('description');
										$post_product_obj->stores_data[$num]['msrp'] = $product->getData('msrp');
										$post_product_obj->stores_data[$num]['price'] = $product->getData('price');  
									}
								}
								
								die;

                                $POST_DATA = json_encode($post_product_obj);
                                $response = $this->CallAPI('product', 'POST', '', $POST_DATA, $token);
                            }
                        }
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
                    $post_order_obj->updated_at = $order->getData('updated_at');
                    $post_order_obj->weight = $order->getData('weight');
					
                    $post_order_obj->items = [];
                    foreach ($order->getAllVisibleItems() as $num=>$item) {
                        $item_object = (object) $item->getData();
                        $post_order_obj->items[$num] = $item_object;
                    }
					
                    $billingAddress  = (object) $order->getBillingAddress()->toArray();
                    $post_order_obj->billing_address = $billingAddress;
                    $shippingAddress = (object) $order->getShippingAddress()->toArray();
                    $post_order_obj->shipping_address = $shippingAddress;

                    $payment = (object) $order->getPayment()->toArray();
                    $post_order_obj->payment = $payment;

					$post_order_obj->histories = [];
					foreach ($order->getStatusHistories() as $order_history){
						$post_order_obj->histories[] = $order_history->getData();
					}			                    

                    $POST_DATA = json_encode($post_order_obj);
                    $response = $this->CallAPI('order', 'POST', '', $POST_DATA, $token);
					
                    $var = print_r($post_order_obj, true);
                    file_put_contents($tmp_path. rand(1, 100000000) . '.log', date('Y-m-d H:i:s') . ': ' . $var . "\n", FILE_APPEND | LOCK_EX);
                }
            }

        //file_put_contents($tmp_path.rand(1,100000000).'.log', date('Y-m-d H:i:s').': '.$var."\n", FILE_APPEND | LOCK_EX);
        echo 'Hello Magento 2! We will change the world!';
        exit;
    }

    protected function CallAPI($method, $data_method, $item_id = '', $data = false, $token = '')
    {
        $curl = curl_init();

        $url = 'http://magetools:81/eapi/';
        $url = 'https://travsim.redfashion.de/eapi/';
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