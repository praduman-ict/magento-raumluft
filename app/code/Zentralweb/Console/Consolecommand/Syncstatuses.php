<?php
namespace Zentralweb\Console\Consolecommand;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\Module\ModuleListInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Exception\StateException;


class Syncstatuses extends Command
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
        $this->setName('zentralweb:syncstatuses');
        $this->setDescription('Sync statuses from m1');
		//$this->setDefinition($commandoptions);

        parent::configure();
    }
    
	protected function execute(InputInterface $input, OutputInterface $output)
    {
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $state = $objectManager->get('Magento\Framework\App\State');
        $state->setAreaCode('frontend');
        $directory = $objectManager->get('\Magento\Framework\Filesystem\DirectoryList');
        $productRepository = $objectManager->get('\Magento\Catalog\Model\ProductRepository');

        $rootPath  =  $directory->getRoot();
        $rows   = array_map('str_getcsv', file($rootPath.DIRECTORY_SEPARATOR.'m1.csv'));
        $header = array_shift($rows);
        $csv    = array();
        foreach($rows as $row) {
            $csv[] = array_combine($header, $row);
        }
        $storeManager = $objectManager->get('\Magento\Store\Model\StoreManagerInterface');

        $repository = $objectManager->get('\Magento\Store\Api\StoreRepositoryInterface');
        $stores = $repository->getList();


        foreach ($csv as $row){
            if(isset($row['sku']) && !empty($row['sku']) && isset($row['status']) && !empty($row['status'])){

                try{
                    echo "Product: ".$row['sku']."\r\n";
                    $product = $objectManager->get('Magento\Catalog\Model\Product')->loadByAttribute('sku', $row['sku']);
                    if ($product) {
                        if ($product->getStatus() != $row['status']) {
                            $product->setStatus($row['status']);
                            $product->save();
                        }
                        foreach ($stores as $store) {
                            $product->addAttributeUpdate('status', $row['status'], $store->getId());
                        }

                    }
                }catch (Exception $e){
                    echo "No Exist Product: ".$row['sku']."\r\n";
                }
            }
        }
		die('done');
    }
	

}