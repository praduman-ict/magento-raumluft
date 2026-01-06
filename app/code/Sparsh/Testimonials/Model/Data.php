<?php


namespace Sparsh\Testimonials\Model;

use Magento\Framework\Model\AbstractModel;

/**
 * Class Data
 * @package Sparsh\Testimonials\Model
 */

class Data extends AbstractModel
{
    /**
     *  initialise resource model
     */
    protected function _construct()
    {
        $this->_init(
            \Sparsh\Testimonials\Model\ResourceModel\Testimonial::class
        );
    }
}
