<?php
namespace Zentralweb\Console\Consolecommand;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\Module\ModuleListInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Exception\StateException;


class Syncrelated extends Command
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
        $this->setName('zentralweb:syncrelated');
        $this->setDescription('Sync reviews from m1');
		//$this->setDefinition($commandoptions);

        parent::configure();
    }
    
	protected function execute(InputInterface $input, OutputInterface $output)
    {

        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $deploymentConfig = $objectManager->create('\Magento\Framework\App\DeploymentConfig');
        $servername = $deploymentConfig->get('db/connection/default/host');
        $dbname2 = $deploymentConfig->get('db/connection/default/dbname');
        $username2 = $deploymentConfig->get('db/connection/default/username');
        $password2 = $deploymentConfig->get('db/connection/default/password');

        $dbname1 = "db-21";
        $username1 = "db-user-21";
        $password1 = "fXnH3V1cY4WKTtxzgjdQ";


        //$conn_m1 = new \mysqli($servername, $username1, $password1,$dbname1) or die("Connect failed: %s\n". $conn_m1 -> error);
        $conn_m2 = new \mysqli($servername, $username2, $password2,$dbname2) or die("Connect failed: %s\n". $conn_m2 -> error);

        // url rewrite stuff
        $sql = 'SELECT * FROM `url_rewrite` WHERE `request_path` LIKE "%default-category/%"';
        $urls = $conn_m2->query($sql);
        if ($urls->num_rows > 0) {
            while ($url = $urls->fetch_assoc()) {
                $new_find = str_replace("default-category/","", $url['request_path']);
                $new_sql = 'SELECT * FROM `url_rewrite` WHERE `request_path` LIKE "'.$new_find.'" 
                        AND `store_id` = '.$url['store_id'];
                $new_urls = $conn_m2->query($new_sql);
                if ($new_urls->num_rows > 0) {
                    $delete_sql = "DELETE FROM `url_rewrite` WHERE `url_rewrite_id` = ".$url['url_rewrite_id'];
                    $conn_m2->query($delete_sql);
                    echo $url['url_rewrite_id'].PHP_EOL;
                    while ($new_url = $new_urls->fetch_assoc()) {
                    }
                }
            }
        }

        $sql = 'SELECT * FROM `url_rewrite` WHERE `request_path` LIKE "%.html.html%"';
        $urls = $conn_m2->query($sql);
        if ($urls->num_rows > 0) {
            while ($url = $urls->fetch_assoc()) {
                $new_find = str_replace(".html.html",".html", $url['request_path']);
                $new_sql = 'SELECT * FROM `url_rewrite` WHERE `request_path` LIKE "'.$new_find.'" 
                        AND `store_id` = '.$url['store_id'];
                $new_urls = $conn_m2->query($new_sql);
                if ($new_urls->num_rows > 0) {
                    $delete_sql = "DELETE FROM `url_rewrite` WHERE `url_rewrite_id` = ".$url['url_rewrite_id'];
                    $conn_m2->query($delete_sql);
                    echo $url['url_rewrite_id'].PHP_EOL;
                    while ($new_url = $new_urls->fetch_assoc()) {
                    }
                }
            }
        }

        $sql = 'SELECT * FROM `url_rewrite` WHERE `target_path` LIKE "%default-category/%"';
        $urls = $conn_m2->query($sql);
        if ($urls->num_rows > 0) {
            while ($url = $urls->fetch_assoc()) {
                $new_find = str_replace("default-category/","", $url['target_path']);
                $new_sql = 'SELECT * FROM `url_rewrite` WHERE `target_path` LIKE "'.$new_find.'" 
                        AND `store_id` = '.$url['store_id'];
                $new_urls = $conn_m2->query($new_sql);
                if ($new_urls->num_rows > 0) {
                    $delete_sql = "DELETE FROM `url_rewrite` WHERE `url_rewrite_id` = ".$url['url_rewrite_id'];
                    $conn_m2->query($delete_sql);
                    echo $url['url_rewrite_id'].PHP_EOL;
                    while ($new_url = $new_urls->fetch_assoc()) {
                    }
                }
            }
        }

        $sql = 'SELECT * FROM `url_rewrite` WHERE `target_path` LIKE "%.html.html%"';
        $urls = $conn_m2->query($sql);
        if ($urls->num_rows > 0) {
            while ($url = $urls->fetch_assoc()) {
                $new_find = str_replace(".html.html",".html", $url['target_path']);
                $new_sql = 'SELECT * FROM `url_rewrite` WHERE `target_path` LIKE "'.$new_find.'" 
                        AND `store_id` = '.$url['store_id'];
                $new_urls = $conn_m2->query($new_sql);
                if ($new_urls->num_rows > 0) {
                    $delete_sql = "DELETE FROM `url_rewrite` WHERE `url_rewrite_id` = ".$url['url_rewrite_id'];
                    $conn_m2->query($delete_sql);
                    echo $url['url_rewrite_id'].PHP_EOL;
                    while ($new_url = $new_urls->fetch_assoc()) {
                    }
                }
            }
        }
        die('asd');

        $sql = 'SELECT * FROM `catalog_product_link`';
        $links = $conn_m1->query($sql);
        if ($links->num_rows > 0) {
            while ($link = $links->fetch_assoc()) {
                //echo '<pre>',print_r($link,1),'</pre>';
                //[link_id] => 1168
                //[product_id] => 41
                //[linked_product_id] => 246
                //$link[link_type_id] => 1
                $sku_product = "";
                $sku_link = "";
                $sql = 'SELECT * FROM `catalog_product_entity` WHERE `entity_id` = ' . $link['product_id'];
                $products = $conn_m1->query($sql);
                if ($products->num_rows > 0) {
                    while ($product = $products->fetch_assoc()) {
                        $sku_product = $product['sku'];
                    }
                }
                $sql = 'SELECT * FROM `catalog_product_entity` WHERE `entity_id` = ' . $link['linked_product_id'];
                $products = $conn_m1->query($sql);
                if ($products->num_rows > 0) {
                    while ($product = $products->fetch_assoc()) {
                        $sku_link = $product['sku'];
                    }
                }
                if(isset($sku_product) && !empty($sku_product) && isset($sku_link) && !empty($sku_link) && $sku_product != $sku_link) {
                    $sql = 'SELECT * FROM `catalog_product_entity` WHERE `sku` LIKE "'.$sku_product.'"';
                    $new_products = $conn_m2->query($sql);
                    $new_product_id = null;
                    if ($new_products->num_rows > 0) {
                        while ($new_product = $new_products->fetch_assoc()) {
                            $new_product_id = $new_product['entity_id'];
                        }
                    }
                    $sql = 'SELECT * FROM `catalog_product_entity` WHERE `sku` LIKE "'.$sku_link.'"';
                    $new_product_links = $conn_m2->query($sql);
                    $new_product_link_id = null;
                    if ($new_product_links->num_rows > 0) {
                        while ($new_product_link = $new_product_links->fetch_assoc()) {
                            $new_product_link_id = $new_product_link['entity_id'];
                        }
                    }

                    if(isset($new_product_id) && !empty($new_product_id) && isset($new_product_link_id) && !empty($new_product_link_id)
                        && $new_product_id != $new_product_link_id) {
                        //[product_id] => 41
                        //[linked_product_id] => 246
                        $sql = 'SELECT * FROM `catalog_product_link` WHERE 
                 `product_id` = '.$new_product_id.'
                  AND `linked_product_id` = '.$new_product_link_id.'
                  AND `link_type_id` ='.$link['link_type_id'];
                        $already_links = $conn_m2->query($sql);
                        if($already_links->num_rows == 0){
                            $insert_sql = "INSERT INTO `catalog_product_link` (`product_id`,`linked_product_id`,`link_type_id`)
                                    VALUES (".$new_product_id.",".$new_product_link_id.", '".$link['link_type_id']."')";

                            if($conn_m2->query($insert_sql)) {
                                echo "ok";
                            }
                            else{
                                die("error can't save attach product");
                            }
                        }
                    }
                }
            }
        } else {
            echo "0 results";
        }
        die('done');
    }
	

}