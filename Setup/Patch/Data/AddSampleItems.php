<?php
/**
 * Copyright © Vendor. All rights reserved.
 */
declare(strict_types=1);

namespace Vendor\Test\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Vendor\Test\Api\ItemRepositoryInterface;
use Vendor\Test\Api\Data\ItemInterfaceFactory;

class AddSampleItems implements DataPatchInterface
{
    /**
     * @var ModuleDataSetupInterface
     */
    private $moduleDataSetup;

    /**
     * @var ItemRepositoryInterface
     */
    private $itemRepository;

    /**
     * @var ItemInterfaceFactory
     */
    private $itemFactory;

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param ItemRepositoryInterface $itemRepository
     * @param ItemInterfaceFactory $itemFactory
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        ItemRepositoryInterface $itemRepository,
        ItemInterfaceFactory $itemFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->itemRepository = $itemRepository;
        $this->itemFactory = $itemFactory;
    }

    /**
     * Apply patch
     *
     * @return void
     */
    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        $sampleData = [
            [
                'subject' => 'Website Performance Optimization',
                'requester' => 'John Smith',
                'assignee' => 'Sandeep Singh',
                'category' => 'feature',
                'priority' => 'high',
                'status' => 'in_progress',
                'work_effort' => 'large',
                'deadline_from' => '2025-12-01',
                'deadline_to' => '2025-12-15',
                'follow_up_date' => '2025-12-05'
            ],
            [
                'subject' => 'Fix checkout page bug',
                'requester' => 'Sarah Johnson',
                'assignee' => 'Sandeep Singh',
                'category' => 'bug',
                'priority' => 'urgent',
                'status' => 'to_be_scheduled',
                'work_effort' => 'medium',
                'deadline_from' => '2025-11-30',
                'deadline_to' => '2025-12-02',
                'follow_up_date' => null
            ],
            [
                'subject' => 'Implement AI-powered product recommendations',
                'requester' => 'Michael Chen',
                'assignee' => 'David Kumar',
                'category' => 'ai',
                'priority' => 'medium',
                'status' => 'scheduled',
                'work_effort' => 'xl',
                'deadline_from' => '2025-12-10',
                'deadline_to' => '2026-01-15',
                'follow_up_date' => '2025-12-20'
            ],
            [
                'subject' => 'Update billing system integration',
                'requester' => 'Emma Davis',
                'assignee' => 'Rajesh Sharma',
                'category' => 'billing',
                'priority' => 'high',
                'status' => 'in_progress',
                'work_effort' => 'large',
                'deadline_from' => '2025-12-01',
                'deadline_to' => '2025-12-20',
                'follow_up_date' => '2025-12-08'
            ],
            [
                'subject' => 'Customer complaint: Slow page loading',
                'requester' => 'James Wilson',
                'assignee' => 'Sandeep Singh',
                'category' => 'complaint',
                'priority' => 'medium',
                'status' => 'pending',
                'work_effort' => 'small',
                'deadline_from' => '2025-11-28',
                'deadline_to' => '2025-12-05',
                'follow_up_date' => '2025-11-30'
            ],
            [
                'subject' => 'Setup automated appointment reminders',
                'requester' => 'Lisa Anderson',
                'assignee' => 'Priya Patel',
                'category' => 'appointments',
                'priority' => 'low',
                'status' => 'to_be_scheduled',
                'work_effort' => 'medium',
                'deadline_from' => '2025-12-15',
                'deadline_to' => '2025-12-30',
                'follow_up_date' => null
            ],
            [
                'subject' => 'Admin panel access issues',
                'requester' => 'Robert Taylor',
                'assignee' => 'Admin Team',
                'category' => 'admin',
                'priority' => 'urgent',
                'status' => 'in_progress',
                'work_effort' => 'small',
                'deadline_from' => '2025-11-29',
                'deadline_to' => '2025-11-30',
                'follow_up_date' => '2025-11-29'
            ],
            [
                'subject' => 'Payment gateway inquiry',
                'requester' => 'Maria Garcia',
                'assignee' => 'Support Team',
                'category' => 'inquiry',
                'priority' => 'low',
                'status' => 'completed',
                'work_effort' => 'small',
                'deadline_from' => '2025-11-20',
                'deadline_to' => '2025-11-25',
                'follow_up_date' => '2025-11-22'
            ],
            [
                'subject' => 'Mobile app development support',
                'requester' => 'David Martinez',
                'assignee' => 'Mobile Team',
                'category' => 'support',
                'priority' => 'medium',
                'status' => 'in_progress',
                'work_effort' => 'xl',
                'deadline_from' => '2025-12-01',
                'deadline_to' => '2026-02-01',
                'follow_up_date' => '2025-12-15'
            ],
            [
                'subject' => 'Outstanding invoice arrear follow-up',
                'requester' => 'Jennifer Brown',
                'assignee' => 'Finance Team',
                'category' => 'arrear',
                'priority' => 'high',
                'status' => 'pending',
                'work_effort' => 'medium',
                'deadline_from' => '2025-11-25',
                'deadline_to' => '2025-12-10',
                'follow_up_date' => '2025-12-01'
            ],
            [
                'subject' => 'General system maintenance',
                'requester' => 'IT Department',
                'assignee' => 'System Admin',
                'category' => 'general',
                'priority' => 'low',
                'status' => 'scheduled',
                'work_effort' => 'medium',
                'deadline_from' => '2025-12-05',
                'deadline_to' => '2025-12-06',
                'follow_up_date' => '2025-12-04'
            ],
            [
                'subject' => 'Implement multi-currency support',
                'requester' => 'Global Sales Team',
                'assignee' => 'Backend Team',
                'category' => 'feature',
                'priority' => 'medium',
                'status' => 'to_be_scheduled',
                'work_effort' => 'large',
                'deadline_from' => '2025-12-20',
                'deadline_to' => '2026-01-31',
                'follow_up_date' => null
            ],
            [
                'subject' => 'Security vulnerability patch',
                'requester' => 'Security Team',
                'assignee' => 'Sandeep Singh',
                'category' => 'bug',
                'priority' => 'urgent',
                'status' => 'in_progress',
                'work_effort' => 'medium',
                'deadline_from' => '2025-11-29',
                'deadline_to' => '2025-11-30',
                'follow_up_date' => '2025-11-29'
            ],
            [
                'subject' => 'Customer data export functionality',
                'requester' => 'Marketing Team',
                'assignee' => 'Data Team',
                'category' => 'feature',
                'priority' => 'low',
                'status' => 'scheduled',
                'work_effort' => 'small',
                'deadline_from' => '2025-12-10',
                'deadline_to' => '2025-12-15',
                'follow_up_date' => '2025-12-12'
            ],
            [
                'subject' => 'Email template design updates',
                'requester' => 'Design Team',
                'assignee' => 'Frontend Team',
                'category' => 'general',
                'priority' => 'low',
                'status' => 'to_be_scheduled',
                'work_effort' => 'small',
                'deadline_from' => '2025-12-08',
                'deadline_to' => '2025-12-22',
                'follow_up_date' => null
            ],
            [
                'subject' => 'AI chatbot integration for customer support',
                'requester' => 'Customer Service',
                'assignee' => 'AI Development Team',
                'category' => 'ai',
                'priority' => 'high',
                'status' => 'in_progress',
                'work_effort' => 'xl',
                'deadline_from' => '2025-11-15',
                'deadline_to' => '2026-01-30',
                'follow_up_date' => '2025-12-10'
            ],
            [
                'subject' => 'Database optimization and indexing',
                'requester' => 'DevOps Team',
                'assignee' => 'Database Admin',
                'category' => 'feature',
                'priority' => 'medium',
                'status' => 'scheduled',
                'work_effort' => 'large',
                'deadline_from' => '2025-12-05',
                'deadline_to' => '2025-12-18',
                'follow_up_date' => '2025-12-06'
            ],
            [
                'subject' => 'Customer refund processing issue',
                'requester' => 'Customer Care',
                'assignee' => 'Billing Team',
                'category' => 'billing',
                'priority' => 'urgent',
                'status' => 'pending',
                'work_effort' => 'small',
                'deadline_from' => '2025-11-28',
                'deadline_to' => '2025-11-29',
                'follow_up_date' => '2025-11-28'
            ],
            [
                'subject' => 'Third-party API integration inquiry',
                'requester' => 'Integration Team',
                'assignee' => 'API Team',
                'category' => 'inquiry',
                'priority' => 'medium',
                'status' => 'in_progress',
                'work_effort' => 'medium',
                'deadline_from' => '2025-11-30',
                'deadline_to' => '2025-12-10',
                'follow_up_date' => '2025-12-02'
            ],
            [
                'subject' => 'Product catalog import error',
                'requester' => 'Catalog Manager',
                'assignee' => 'Backend Team',
                'category' => 'bug',
                'priority' => 'high',
                'status' => 'to_be_scheduled',
                'work_effort' => 'medium',
                'deadline_from' => '2025-12-01',
                'deadline_to' => '2025-12-03',
                'follow_up_date' => null
            ]
        ];

        foreach ($sampleData as $data) {
            try {
                $item = $this->itemFactory->create();
                $item->setSubject($data['subject']);
                $item->setRequester($data['requester']);
                $item->setAssignee($data['assignee']);
                $item->setCategory($data['category']);
                $item->setPriority($data['priority']);
                $item->setStatus($data['status']);
                $item->setWorkEffort($data['work_effort']);
                $item->setData('deadline_from', $data['deadline_from']);
                $item->setData('deadline_to', $data['deadline_to']);
                $item->setFollowUpDate($data['follow_up_date']);
                
                $this->itemRepository->save($item);
            } catch (\Exception $e) {
                // Log error but continue with other items
                continue;
            }
        }

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    /**
     * Get aliases
     *
     * @return array
     */
    public function getAliases()
    {
        return [];
    }

    /**
     * Get dependencies
     *
     * @return array
     */
    public static function getDependencies()
    {
        return [];
    }
}
