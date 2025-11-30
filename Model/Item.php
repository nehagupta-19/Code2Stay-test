<?php
/**
 * Copyright © Vendor. All rights reserved.
 */
declare(strict_types=1);

namespace Vendor\Test\Model;

use Vendor\Test\Api\Data\ItemInterface;
use Magento\Framework\Model\AbstractModel;

class Item extends AbstractModel implements ItemInterface
{
    /**
     * @var string
     */
    protected $_eventPrefix = 'vendor_test_item';

    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Vendor\Test\Model\ResourceModel\Item::class);
    }

    /**
     * @inheritDoc
     */
    public function getEntityId()
    {
        return $this->getData(self::ENTITY_ID);
    }

    /**
     * @inheritDoc
     */
    public function setEntityId($entityId)
    {
        return $this->setData(self::ENTITY_ID, $entityId);
    }

    /**
     * @inheritDoc
     */
    public function getSubject()
    {
        return $this->getData(self::SUBJECT);
    }

    /**
     * @inheritDoc
     */
    public function setSubject($subject)
    {
        return $this->setData(self::SUBJECT, $subject);
    }

    /**
     * @inheritDoc
     */
    public function getRequester()
    {
        return $this->getData(self::REQUESTER);
    }

    /**
     * @inheritDoc
     */
    public function setRequester($requester)
    {
        return $this->setData(self::REQUESTER, $requester);
    }

    /**
     * @inheritDoc
     */
    public function getAssignee()
    {
        return $this->getData(self::ASSIGNEE);
    }

    /**
     * @inheritDoc
     */
    public function setAssignee($assignee)
    {
        return $this->setData(self::ASSIGNEE, $assignee);
    }

    /**
     * @inheritDoc
     */
    public function getCategory()
    {
        return $this->getData(self::CATEGORY);
    }

    /**
     * @inheritDoc
     */
    public function setCategory($category)
    {
        return $this->setData(self::CATEGORY, $category);
    }

    /**
     * @inheritDoc
     */
    public function getPriority()
    {
        return $this->getData(self::PRIORITY);
    }

    /**
     * @inheritDoc
     */
    public function setPriority($priority)
    {
        return $this->setData(self::PRIORITY, $priority);
    }

    /**
     * @inheritDoc
     */
    public function getStatus()
    {
        return $this->getData(self::STATUS);
    }

    /**
     * @inheritDoc
     */
    public function setStatus($status)
    {
        return $this->setData(self::STATUS, $status);
    }

    /**
     * @inheritDoc
     */
    public function getWorkEffort()
    {
        return $this->getData(self::WORK_EFFORT);
    }

    /**
     * @inheritDoc
     */
    public function setWorkEffort($workEffort)
    {
        return $this->setData(self::WORK_EFFORT, $workEffort);
    }

    /**
     * @inheritDoc
     */
    public function getFollowUpDate()
    {
        return $this->getData(self::FOLLOW_UP_DATE);
    }

    /**
     * @inheritDoc
     */
    public function setFollowUpDate($followUpDate)
    {
        return $this->setData(self::FOLLOW_UP_DATE, $followUpDate);
    }
}
