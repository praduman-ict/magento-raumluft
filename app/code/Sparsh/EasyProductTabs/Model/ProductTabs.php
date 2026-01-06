<?php
/**
 * Sparsh EasyProductTabs
 * php version 7.0.31
 *
 * @category Sparsh
 * @package   Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */

namespace Sparsh\EasyProductTabs\Model;

use Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface;
use Magento\Framework\Model\Context;
use Magento\Framework\Registry;
use Magento\Framework\Data\FormFactory;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\CatalogRule\Model\Rule\Condition\CombineFactory;
use Magento\CatalogRule\Model\Rule\Action\CollectionFactory;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Api\AttributeValueFactory;
use Magento\Framework\Api\ExtensionAttributesFactory;
use Magento\Framework\Serialize\Serializer\Json;

/**
 * Class ProductTabs
 *
 * @category Sparsh
 * @package  Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
class ProductTabs extends \Magento\Rule\Model\AbstractModel implements ProductTabsInterface
{
    const STATUS_ENABLED = 1;
    const STATUS_DISABLED = 0;

    /**
     * @var CombineFactory
     */
    public $condCombineFactory;

    /**
     * @var CollectionFactory
     */
    public $condProdCombineF;

    /**
     * ProductTabs constructor.
     * @param Context $context
     * @param Registry $registry
     * @param FormFactory $formFactory
     * @param TimezoneInterface $localeDate
     * @param CombineFactory $condCombineFactory
     * @param CollectionFactory $condProdCombineF
     * @param AbstractResource|null $resource
     * @param AbstractDb|null $resourceCollection
     * @param array $data
     * @param ExtensionAttributesFactory|null $extensionFactory
     * @param AttributeValueFactory|null $customAttributeFactory
     * @param Json|null $serializer
     */
    public function __construct(
        Context $context,
        Registry $registry,
        FormFactory $formFactory,
        TimezoneInterface $localeDate,
        CombineFactory $condCombineFactory,
        CollectionFactory $condProdCombineF,
        AbstractResource $resource = null,
        AbstractDb $resourceCollection = null,
        array $data = [],
        ExtensionAttributesFactory $extensionFactory = null,
        AttributeValueFactory $customAttributeFactory = null,
        Json $serializer = null
    ) {
        $this->condCombineFactory = $condCombineFactory;
        $this->condProdCombineF = $condProdCombineF;
        parent::__construct($context, $registry, $formFactory, $localeDate, $resource, $resourceCollection, $data, $extensionFactory, $customAttributeFactory, $serializer);
    }

    /**
     * Define resource model
     */
    protected function _construct()
    {
        parent::_construct();
        $this->_init(\Sparsh\EasyProductTabs\Model\ResourceModel\ProductTabs::class);
        $this->setIdFieldName('tab_id');
    }

    /**
     * @param string $formName
     * @return string
     */
    public function getConditionsFieldSetId($formName = '')
    {
        return $formName . 'rule_conditions_fieldset_' . $this->getId();
    }

    /**
     * Get Stores
     *
     * @return array
     */
    public function getStores()
    {
        return $this->hasData('stores') ? $this->getData('stores') : (array)$this->getData('store_id');
    }

    /**
     * Get Name
     *
     * @return string
     */
    public function getName()
    {
        // TODO: Implement getName() method.
        return $this->getData(self::NAME);
    }

    /**
     * Is active
     *
     * @return bool|null
     */
    public function isActive()
    {
        // TODO: Implement isActive() method.
        return $this->getData(self::IS_ACTIVE);
    }

    /**
     * Get Sort Order
     *
     * @return string|null
     */
    public function getSortOrder()
    {
        // TODO: Implement getSortOrder() method.
        return $this->getData(self::SORT_ORDER);
    }

    /**
     * Get creation time
     *
     * @return string|null
     */
    public function getCreationTime()
    {
        // TODO: Implement getCreationTime() method.
        return $this->getData(self::CREATION_TIME);
    }

    /**
     * Get updation time
     *
     * @return string|null
     */
    public function getUpdationTime()
    {
        // TODO: Implement getUpdationTime() method.
        return $this->getData(self::UPDATION_TIME);
    }

    /**
     * Set Name
     *
     * @param string $name
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setName($name)
    {
        // TODO: Implement setName() method.
        return $this->setData(self::NAME, $name);
    }

    /**
     * Set is active
     *
     * @param int|bool $isActive
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setIsActive($isActive)
    {
        // TODO: Implement setIsActive() method.
        return $this->setData(self::IS_ACTIVE, $isActive);
    }

    /**
     * Set Sort Order
     *
     * @param $sortorder
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setSortOrder($sortorder)
    {
        // TODO: Implement setSortOrder() method.
        return $this->setData(self::SORT_ORDER, $sortorder);
    }

    /**
     * Set creation time
     *
     * @param string $creationTime
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setCreationTime($creationTime)
    {
        // TODO: Implement setCreationTime() method.
        return $this->setData(self::CREATION_TIME, $creationTime);
    }

    /**
     * Set updation time
     *
     * @param $updationTime
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setUpdationTime($updationTime)
    {
        // TODO: Implement setUpdationTime() method.
        return $this->setData(self::UPDATION_TIME, $updationTime);
    }

    /**
     * Get Label
     *
     * @return string|null
     */
    public function getLabel()
    {
        // TODO: Implement getLabel() method.
        return $this->getData(self::LABEL);
    }

    /**
     * Set Condition
     *
     * @param $condition
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setConditionsSerialized($condition)
    {
        // TODO: Implement setCondition() method.
        return $this->setData(self::CONDITIONS_SERIALIZZED, $condition);
    }

    /**
     * Get Condition
     *
     * @return string|null
     */
    public function getConditionsSerialized()
    {
        // TODO: Implement getCondition() method.
        return $this->getData(self::CONDITIONS_SERIALIZZED);
    }

    /**
     * Get Type
     *
     * @return string|null
     */
    public function getType()
    {
        // TODO: Implement getType() method.
        return $this->getData(self::TYPE);
    }

    /**
     * Set Content
     *
     * @param $content
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setContent($content)
    {
        // TODO: Implement setContent() method.
        return $this->setData(self::CONTENT, $content);
    }

    /**
     * Set Label
     *
     * @param $description
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setLabel($label)
    {
        // TODO: Implement setLabel() method.
        return $this->setData(self::LABEL, $label);
    }

    /**
     * Set Type
     *
     * @param $city
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setType($type)
    {
        // TODO: Implement setType() method.
        return $this->setData(self::TYPE, $type);
    }

    /**
     * Set Content
     *
     * @param $content
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function getContent()
    {
        // TODO: Implement getContent() method.
        return $this->getData(self::CONTENT);
    }

    /**
     * Getter for rule combine conditions instance
     *
     * @return \Magento\Rule\Model\Condition\Combine
     */
    public function getConditionsInstance()
    {
        // TODO: Implement getConditionsInstance() method.
        return $this->condCombineFactory->create();
    }

    /**
     * Getter for rule actions collection instance
     *
     * @return \Magento\Rule\Model\Action\Collection
     */
    public function getActionsInstance()
    {
        // TODO: Implement getActionsInstance() method.
        return $this->condProdCombineF->create();
    }
}
