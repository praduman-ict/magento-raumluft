<?php

namespace Sparsh\Testimonials\Model\Category\Attribute\Source;

/**
 * Class Category
 * @package Sparsh\Testimonials\Model\Category\Attribute\Source
 * for use status enable or disable
 */
class Category implements \Magento\Framework\Option\ArrayInterface
{
    //Below function is supposed to return options.
    public function toOptionArray()
    {
        return [
            ['value' => 'Enabled', 'label' => 'Enabled'],
            ['value' => 'Disabled', 'label' => 'Disabled']
        ];
    }
}
