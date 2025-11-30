<?php
/**
 * Copyright © Vendor. All rights reserved.
 */
declare(strict_types=1);

namespace Vendor\Test\Api;

use Vendor\Test\Api\Data\ItemInterface;
use Magento\Framework\Api\SearchCriteriaInterface;

interface ItemRepositoryInterface
{
    /**
     * Save item
     *
     * @param ItemInterface $item
     * @return ItemInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(ItemInterface $item);

    /**
     * Retrieve item by ID
     *
     * @param int $entityId
     * @return ItemInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getById($entityId);

    /**
     * Delete item
     *
     * @param ItemInterface $item
     * @return bool
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(ItemInterface $item);

    /**
     * Delete item by ID
     *
     * @param int $entityId
     * @return bool
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($entityId);
}
