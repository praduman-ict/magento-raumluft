<?php
namespace Zentralweb\Console\Consolecommand;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\Module\ModuleListInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Exception\StateException;


class Fixsameimages extends Command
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
        $this->setName('zentralweb:fixsameimages');
        $this->setDescription('Sync reviews from m1');
		//$this->setDefinition($commandoptions);

        parent::configure();
    }
    
	protected function execute(InputInterface $input, OutputInterface $output)
    {
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $deploymentConfig = $objectManager->create('\Magento\Framework\App\DeploymentConfig');
        $servername = $deploymentConfig->get('db/connection/default/host');
        $dbname2 = $deploymentConfig->get('db/connection/default/dbname');
        $username2 = $deploymentConfig->get('db/connection/default/username');
        $password2 = $deploymentConfig->get('db/connection/default/password');


        $dbname1 = "db-11";
        $username1 = "db-user-11";
        $password1 = "7gFax@mMpsQe#q8BKJ4b";

        $media_prefix = "https://raumluft-shop.de/pub/media/catalog/product";

        $conn_m1 = new \mysqli($servername, $username1, $password1,$dbname1) or die("Connect failed: %s\n". $conn_m1 -> error);
        $conn_m2 = new \mysqli($servername, $username2, $password2,$dbname2) or die("Connect failed: %s\n". $conn_m2 -> error);


        $sql = "SELECT `entity_id`,COUNT(*) as `cnt` FROM `catalog_product_entity_varchar` WHERE `value` LIKE '%jpg%' OR `value` LIKE '%png%' GROUP BY `entity_id` HAVING `cnt` >= 2 ORDER BY `cnt` ASC";
        $galery_entities = $conn_m2->query($sql);
        $total_num = 0;
        if ($galery_entities->num_rows > 0) {
            while ($galery_entitiy = $galery_entities->fetch_assoc()) {
                $array_sort = ['value_id','value'];
                foreach ($array_sort as $sort) {
                    $array_order = ['ASC', 'DESC'];
                    foreach ($array_order as $order) {
                        $sql = "SELECT * FROM `catalog_product_entity_varchar` WHERE 
                                `entity_id` = " . $galery_entitiy['entity_id'] . "
                                 AND (`value` LIKE '%jpg%' OR `value` LIKE '%png%') 
                                 ORDER BY `".$sort."` " . $order;
                        $product_galery_entities = $conn_m2->query($sql);
                        if ($product_galery_entities->num_rows > 0) {
                            $k = 0;
                            $first = null;
                            while ($product_galery_entity = $product_galery_entities->fetch_assoc()) {
                                $k++;
                                if ($k == 1) {
                                    $first = $product_galery_entity['value'];
                                } else {
                                    if ($first != $product_galery_entity['value']) {
                                        if ($this->checksame($media_prefix . $first, $media_prefix . $product_galery_entity['value'])) {
                                            $total_num++;
                                            $update_sql = "UPDATE `catalog_product_entity_varchar` SET `value` = '" . $first . "' WHERE `value_id` = " . $product_galery_entity['value_id'];
                                            if ($conn_m2->query($update_sql)) {
                                                echo $galery_entitiy['entity_id'] . "<br>";
                                            } else {
                                                die("error can't update catalog_product_entity_varchar");
                                            }
                                        }
                                    }
                                }

                                if (!empty($first)) {
                                    $sql = "SELECT * FROM `catalog_product_entity_media_gallery_value` WHERE `entity_id` = " . $galery_entitiy['entity_id'] . "  ORDER BY `value_id` ASC";
                                    $entities_media = $conn_m2->query($sql);
                                    $entities_media_array = [];
                                    if ($entities_media->num_rows > 0) {
                                        while ($entitiy_media = $entities_media->fetch_assoc()) {
                                            $entities_media_array[] = $entitiy_media['value_id'];
                                        }
                                    }

                                    if (!empty($entities_media_array)) {
                                        $imploded = implode(',', $entities_media_array);
                                        $sql = "SELECT * FROM `catalog_product_entity_media_gallery` 
                                        WHERE `value_id`IN (" . $imploded . ") 
                                        ORDER BY `value_id` ASC";
                                        $product_entities_media = $conn_m2->query($sql);
                                        if ($product_entities_media->num_rows > 0) {
                                            while ($product_entity_media = $product_entities_media->fetch_assoc()) {
                                                if ($first != $product_entity_media['value']) {
                                                    if ($this->checksame($media_prefix . $first, $media_prefix . $product_entity_media['value'])) {
                                                        $update_sql = "UPDATE `catalog_product_entity_media_gallery` SET `value` = '" . $first . "' 
                                                           WHERE `value_id` = " . $product_entity_media['value_id'];
                                                        if ($conn_m2->query($update_sql)) {
                                                            echo $galery_entitiy['entity_id'] . "<br>";
                                                        } else {
                                                            die("error can't update catalog_product_entity_media_gallery");
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    public function checksame($file1,$file2){
        if(@getimagesize($file1) && @getimagesize($file2)){
            if (md5_file($file1) === md5_file($file2)) {
                return true;
            } else {
                return false;
            }
        }
        else{
            return false;
        }
    }


}