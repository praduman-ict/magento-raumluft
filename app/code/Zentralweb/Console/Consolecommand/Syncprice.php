<?php
namespace Zentralweb\Console\Consolecommand;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\Module\ModuleListInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Exception\StateException;


class Syncprice extends Command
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
        $this->setName('zentralweb:syncprice');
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


        $conn_m1 = new \mysqli($servername, $username1, $password1,$dbname1) or die("Connect failed: %s\n". $conn_m1 -> error);
        $conn_m2 = new \mysqli($servername, $username2, $password2,$dbname2) or die("Connect failed: %s\n". $conn_m2 -> error);


		$objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $state = $objectManager->get('Magento\Framework\App\State');
        $state->setAreaCode('frontend');
        $price_id = 75;

        $sql = 'SELECT * FROM `catalog_product_entity_decimal` WHERE `attribute_id` = '.$price_id;
        $prices = $conn_m1->query($sql);
        if ($prices->num_rows > 0) {
            while ($price = $prices->fetch_assoc()) {
                $sku = "";
                $sql = 'SELECT * FROM `catalog_product_entity` WHERE `entity_id` = ' . $price['entity_id'];
                $products = $conn_m1->query($sql);
                if ($products->num_rows > 0) {
                    while ($product = $products->fetch_assoc()) {
                        $sku = $product['sku'];
                    }
                }

                $new_product = "";
                $productcollection = $objectManager->create('Magento\Catalog\Model\ResourceModel\Product\Collection')
                    ->setFlag('has_stock_status_filter', false)
                    ->addAttributeToSelect('*')
                    ->addAttributeToFilter('sku', ['eq' => $sku]);
                foreach($productcollection as $productcollection_el){
                    $new_product = $productcollection_el;
                }
                if($new_product){
                    if($new_product->getPrice() != $price['value']){
                        $new_product->setPrice($price['value']);
                        $new_product->save();
                        echo "save product ".$new_product->getId().PHP_EOL;
                    }
                }
            }
        }


		die('done');
    }
	

}