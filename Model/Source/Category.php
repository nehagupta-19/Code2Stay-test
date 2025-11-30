<?php
/**
 * Copyright © Vendor. All rights reserved.
 */
declare(strict_types=1);

namespace Vendor\Test\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Category implements OptionSourceInterface
{
    /**
     * Get options
     *
     * @return array
     */
    public function toOptionArray()
    {
        return [
            ['value' => '', 'label' => __('No category specified')],
            ['value' => 'admin', 'label' => __('Admin')],
            ['value' => 'ai', 'label' => __('AI')],
            ['value' => 'appointments', 'label' => __('Appointments')],
            ['value' => 'arrear', 'label' => __('Arrear')],
            ['value' => 'billing', 'label' => __('Billing')],
            ['value' => 'bug', 'label' => __('Bug')],
            ['value' => 'complaint', 'label' => __('Complaint')],
            ['value' => 'feature', 'label' => __('Feature')],
            ['value' => 'general', 'label' => __('General')],
            ['value' => 'inquiry', 'label' => __('Inquiry')],
            ['value' => 'support', 'label' => __('Support')]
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
