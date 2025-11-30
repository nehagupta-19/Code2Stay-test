<?php
/**
 * Copyright © Vendor. All rights reserved.
 */
declare(strict_types=1);

namespace Vendor\Test\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Status implements OptionSourceInterface
{
    /**
     * Get options
     *
     * @return array
     */
    public function toOptionArray()
    {
        return [
            ['value' => 'to_be_scheduled', 'label' => __('To be scheduled')],
            ['value' => 'scheduled', 'label' => __('Scheduled')],
            ['value' => 'in_progress', 'label' => __('In Progress')],
            ['value' => 'pending', 'label' => __('Pending')],
            ['value' => 'completed', 'label' => __('Completed')],
            ['value' => 'cancelled', 'label' => __('Cancelled')]
        ];
    }

    /**
     * Get options as array
     *
     * @return array
     */
    public function getAllOptions()
    {
        return $this->toOptionArray();
    }
}
