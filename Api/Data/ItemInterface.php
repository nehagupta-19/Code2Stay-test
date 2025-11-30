<?php
/**
 * Copyright © Vendor. All rights reserved.
 */
declare(strict_types=1);

namespace Vendor\Test\Api\Data;

interface ItemInterface
{
    const ENTITY_ID = 'entity_id';
    const SUBJECT = 'subject';
    const REQUESTER = 'requester';
    const ASSIGNEE = 'assignee';
    const CATEGORY = 'category';
    const PRIORITY = 'priority';
    const STATUS = 'status';
    const WORK_EFFORT = 'work_effort';
    const DEADLINE_FROM = 'deadline_from';
    const DEADLINE_TO = 'deadline_to';
    const FOLLOW_UP_DATE = 'follow_up_date';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    /**
     * Get entity ID
     *
     * @return int|null
     */
    public function getEntityId();

    /**
     * Set entity ID
     *
     * @param int $entityId
     * @return $this
     */
    public function setEntityId($entityId);

    /**
     * Get subject
     *
     * @return string|null
     */
    public function getSubject();

    /**
     * Set subject
     *
     * @param string $subject
     * @return $this
     */
    public function setSubject($subject);

    /**
     * Get requester
     *
     * @return string|null
     */
    public function getRequester();

    /**
     * Set requester
     *
     * @param string $requester
     * @return $this
     */
    public function setRequester($requester);

    /**
     * Get assignee
     *
     * @return string|null
     */
    public function getAssignee();

    /**
     * Set assignee
     *
     * @param string $assignee
     * @return $this
     */
    public function setAssignee($assignee);

    /**
     * Get category
     *
     * @return string|null
     */
    public function getCategory();

    /**
     * Set category
     *
     * @param string $category
     * @return $this
     */
    public function setCategory($category);

    /**
     * Get priority
     *
     * @return string|null
     */
    public function getPriority();

    /**
     * Set priority
     *
     * @param string $priority
     * @return $this
     */
    public function setPriority($priority);

    /**
     * Get status
     *
     * @return string|null
     */
    public function getStatus();

    /**
     * Set status
     *
     * @param string $status
     * @return $this
     */
    public function setStatus($status);

    /**
     * Get work effort
     *
     * @return string|null
     */
    public function getWorkEffort();

    /**
     * Set work effort
     *
     * @param string $workEffort
     * @return $this
     */
    public function setWorkEffort($workEffort);

    /**
     * Get follow up date
     *
     * @return string|null
     */
    public function getFollowUpDate();

    /**
     * Set follow up date
     *
     * @param string $followUpDate
     * @return $this
     */
    public function setFollowUpDate($followUpDate);
}
