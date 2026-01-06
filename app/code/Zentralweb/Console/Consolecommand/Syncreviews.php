<?php
namespace Zentralweb\Console\Consolecommand;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\Module\ModuleListInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Exception\StateException;


class Syncreviews extends Command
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
        $this->setName('zentralweb:syncreviews');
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

        $_ratingOptions = array(
            1 => array(1 => 1,  2 => 2,  3 => 3,  4 => 4,  5 => 5),   //quality
            2 => array(1 => 6,  2 => 7,  3 => 8,  4 => 9,  5 => 10),  //value
            3 => array(1 => 11, 2 => 12, 3 => 13, 4 => 14, 5 => 15),  //price
            4 => array(1 => 16, 2 => 17, 3 => 18, 4 => 19, 5 => 20)   //rating
        );
		$objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $state = $objectManager->get('Magento\Framework\App\State');
        $state->setAreaCode('frontend');

        $sql = 'SELECT * FROM `review` WHERE `entity_id` = 1';
        $reviews_bd = $conn_m1->query($sql);
        if ($reviews_bd->num_rows > 0) {
            while ($review_bd = $reviews_bd->fetch_assoc()) {
                $sql = 'SELECT * FROM `review_detail` WHERE `review_id` ='.$review_bd['review_id'];
                $review_details = $conn_m1->query($sql);
                if ($review_details->num_rows > 0) {
                    while ($review_detail = $review_details->fetch_assoc()) {
                        $created_at = $review_bd['created_at'];

                        $sql = 'SELECT * FROM `rating_option_vote` WHERE `review_id` ='.$review_bd['review_id'];
                        $ratings = $conn_m1->query($sql);
                        $ratings_array = [];
                        $ratingOptions = [];
                        if ($ratings->num_rows > 0) {
                            while ($rating = $ratings->fetch_assoc()) {
                                $ratings_array[] = $rating['value'];
                                $ratingOptions[$rating['rating_id']] = $_ratingOptions[$rating['rating_id']][$rating['value']];
                            }
                        }
                        $sku = '';
                        $sql = 'SELECT * FROM `catalog_product_entity` WHERE `entity_id` = ' . $review_bd['entity_pk_value'];
                        $products = $conn_m1->query($sql);
                        if ($products->num_rows > 0) {
                            while ($product = $products->fetch_assoc()) {
                                $sku = $product['sku'];
                            }
                        }
                        if(empty($sku)){
                            continue;
                        }
                        $new_product = null;
                        $productcollection = $objectManager->create('Magento\Catalog\Model\ResourceModel\Product\Collection')
                            ->setFlag('has_stock_status_filter', false)
                            ->addAttributeToSelect('*')
                            ->addAttributeToFilter('sku', ['eq' => $sku]);
                        foreach($productcollection as $productcollection_el){
                            $new_product = $productcollection_el;
                        }

                        //$new_product = $this->productRepository->get($sku);
                        if($new_product != null) {
                            $new_product_id = $new_product->getId();
                            $customerId=null; //for Guest user $customerId=Null;
                            $customerNickName= $review_detail['nickname'];
                            $reviewTitle=$review_detail['title'];
                            $reviewDetail=$review_detail['detail'];
                            $StoreId=0;


                            $_review = $objectManager->get("Magento\Review\Model\Review")
                                ->setEntityPkValue($new_product_id)    //product Id
                                ->setStatusId(\Magento\Review\Model\Review::STATUS_APPROVED)// pending/approved
                                ->setTitle($reviewTitle)
                                ->setDetail($reviewDetail)
                                ->setEntityId(1)
                                ->setStoreId($StoreId)
                                ->setStores(1)
                                ->setCustomerId($customerId)//get dynamically here
                                ->setNickname($customerNickName)
                                ->setId(null)
                                ->save();


                            echo "Review Has been saved ";

                            echo "/////FOR SAVING RATING /////////
     ///////////////////////////////";

                            $ratingFactory = $objectManager->get("\Magento\Review\Model\RatingFactory");
                            foreach ($ratingOptions as $ratingId => $optionIds){
                                $ratingFactory->create()
                                    ->setRatingId($ratingId)
                                    ->setReviewId($_review->getId())
                                    ->addOptionVote($optionIds, $new_product_id);
                            }
                            echo  "Latest REVIEW ID ===".$_review->getId()."\r\n";
                            $_review->aggregate();
                            $_review->setCreatedAt($created_at)->save();
                            echo "Rating has been saved submitted  successfully \r\n";
                        }
                        else{
                           // echo "can't find product by sku ".$sku.PHP_EOL;
                            //die();
                        }
                    }
                }
            }
        }


		die('done');
    }
	

}