<?php
namespace Zentralweb\Console\Consolecommand;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\Module\ModuleListInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Exception\StateException;


class Multiselect extends Command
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
        $this->setName('zentralweb:multiselect');
        $this->setDescription('Sync reviews from m1');
		//$this->setDefinition($commandoptions);

        parent::configure();
    }
    
	protected function execute(InputInterface $input, OutputInterface $output)
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $state = $objectManager->get('Magento\Framework\App\State');
        $state->setAreaCode('frontend');
        $fileSystem = $objectManager->create('\Magento\Framework\Filesystem');
        $tmp_path  = $fileSystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::TMP)->getAbsolutePath();

        $multiselects = file_get_contents($tmp_path.'/multiselect.log');
        $multiselects = json_decode($multiselects);
        foreach ($multiselects as $sku=>$multiselect){
            if($sku != "12652"){
                //continue;
            }
            $new_product = null;
            $productcollection = $objectManager->create('Magento\Catalog\Model\ResourceModel\Product\Collection')
                ->setFlag('has_stock_status_filter', false)
                ->addAttributeToSelect('*')
                ->addAttributeToFilter('sku', ['eq' => $sku]);
            foreach($productcollection as $productcollection_el){
                $new_product = $productcollection_el;
            }
            if($new_product) {
                foreach($multiselect as $code=>$values){
                    if($code != "filtering_methods"){
                        //continue;
                    }
                    $option_ids = array();
                    $attr = $new_product->getResource()->getAttribute($code);
                    if($attr) {
                        if ($attr->usesSource()) {
                            if (!is_array($values)) {
                                $values = [$values];
                            }
                            foreach ($values as $value) {
                                $option_id = $attr->getSource()->getOptionId($value);
                                $option_ids[] = $option_id;
                            }
                        }
                    }

                    $product = $this->productRepository->getById($new_product->getId());

                    if(!empty($option_ids)) {
                        $product->setData($code, $option_ids);
                        $this->productRepository->save($product);
                        echo "save sku - ".$sku." product_id - ".$new_product->getId().PHP_EOL;
                    }
                    else{
                        echo "can't save sku - ".$sku." product_id - ".$new_product->getId().PHP_EOL;
                    }
                }
            }
        }

        die('done');
    }
	

}