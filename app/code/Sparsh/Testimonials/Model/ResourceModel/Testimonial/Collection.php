<?php


namespace Sparsh\Testimonials\Model\ResourceModel\Testimonial;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Class Collection
 * @package Sparsh\Testimonials\Model\ResourceModel\Testimonial
 */
class Collection extends AbstractCollection
{

    /**
     * initialise model and resource model
     */
    protected function _construct()
    {
        $this->_init(
            \Sparsh\Testimonials\Model\Data::class,
            \Sparsh\Testimonials\Model\ResourceModel\Testimonial::class
        );
    }

    /**
     * @return string
     * get field name
     */
    public function getIdFieldName()
    {
        return 'testimonial_id';
    }
}
