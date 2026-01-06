<?php

namespace Sparsh\Testimonials\Model\Category\Attribute\Source;

/**
 * Class Boolean
 * @package Sparsh\Testimonials\Model\Category\Attribute\Source
 * For use Yes or No option
 */
class Boolean implements \Magento\Framework\Option\ArrayInterface
{

    //Below function is supposed to return options.
    public function toOptionArray()
    {
        return [
            ['value' => 'Yes', 'label' => 'Yes'],
            ['value' => 'No', 'label' => 'No']
        ];
    }
}
