<?php

namespace Sparsh\Testimonials\Model\ResourceModel;

use \Magento\Framework\Model\ResourceModel\Db\AbstractDb;

/**
 * Class Testimonial
 * @package Sparsh\Testimonials\Model\ResourceModel
 */
class Testimonial extends AbstractDb
{
    /**
     * initialise table and primary id
     */
    protected function _construct()
    {
        $this->_init('sparsh_testimonials', 'testimonial_id');
    }
}
