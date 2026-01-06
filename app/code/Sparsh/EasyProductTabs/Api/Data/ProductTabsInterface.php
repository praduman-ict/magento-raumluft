<?php
/**
 * Sparsh EasyProductTabs Module
 * php version 7.0.31
 *
 * @category Sparsh
 * @package  Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
namespace Sparsh\EasyProductTabs\Api\Data;

/**
 * Interface ProductTabsInterface
 *
 * @category Sparsh
 * @package  Sparsh_EasyProductTabs
 * @author   Sparsh <magento@sparsh-technologies.com>
 * @license  https://www.sparsh-technologies.com  Open Software License (OSL 3.0)
 * @link     https://www.sparsh-technologies.com
 */
interface ProductTabsInterface
{
    /**
     * Constants for keys of data array. Identical to the name of the getter in snake case
     */
    const TAB_ID = 'tab_id';
    const NAME = 'name';
    const LABEL = 'label';
    const IS_ACTIVE     = 'is_active';
    const SORT_ORDER = 'sort_order';
    const TYPE = 'type';
    const CONTENT = 'content';
    const CONDITIONS_SERIALIZZED = 'conditions_serialized';
    const CREATION_TIME = 'creation_time';
    const UPDATION_TIME   = 'updation_time';

    /**
     * Get ID
     *
     * @return int|null
     */
    public function getId();
    /**
     * Get Name
     *
     * @return string
     */
    public function getName();
    /**
     * Get Label
     *
     * @return string|null
     */
    public function getLabel();
    /**
     * Is active
     *
     * @return bool|null
     */
    public function isActive();
    /**
     * Get Sort Order
     *
     * @return string|null
     */
    public function getSortOrder();
    /**
     * Get Content
     *
     * @return string|null
     */
    public function getContent();
    /**
     * Get Condition
     *
     * @return string|null
     */
    public function getConditionsSerialized();
    /**
     * Get Type
     *
     * @return string|null
     */
    public function getType();
    /**
     * Get creation time
     *
     * @return string|null
     */
    public function getCreationTime();
    /**
     * Get updation time
     *
     * @return string|null
     */
    public function getUpdationTime();
    /**
     * Set ID
     *
     * @param int $id
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setId($id);
    /**
     * Set Name
     *
     * @param string $name
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setName($name);
    /**
     * Set Label
     *
     * @param string $label
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setLabel($label);
    /**
     * Set is active
     *
     * @param int|bool $isActive
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setIsActive($isActive);
    /**
     * Set Sort Order
     *
     * @param int $sortorder
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setSortOrder($sortorder);
    /**
     * Set Type
     *
     * @param string $city
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setType($type);
    /**
     * Set Condition
     *
     * @param string $condition
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setConditionsSerialized($condition);
    /**
     * Set Content
     *
     * @param string $content
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setContent($content);
    /**
     * Set creation time
     *
     * @param time $creationTime
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setCreationTime($creationTime);
    /**
     * Set updation time
     *
     * @param time $updationTime
     * @return \Sparsh\EasyProductTabs\Api\Data\ProductTabsInterface
     */
    public function setUpdationTime($updationTime);
}
