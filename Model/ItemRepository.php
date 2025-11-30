<?php
/**
 * Copyright © Vendor. All rights reserved.
 */
declare(strict_types=1);

namespace Vendor\Test\Model;

use Vendor\Test\Api\ItemRepositoryInterface;
use Vendor\Test\Api\Data\ItemInterface;
use Vendor\Test\Model\ItemFactory;
use Vendor\Test\Model\ResourceModel\Item as ResourceItem;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\CouldNotDeleteException;

class ItemRepository implements ItemRepositoryInterface
{
    /**
     * @var ResourceItem
     */
    protected $resource;

    /**
     * @var ItemFactory
     */
    protected $itemFactory;

    /**
     * @param ResourceItem $resource
     * @param ItemFactory $itemFactory
     */
    public function __construct(
        ResourceItem $resource,
        ItemFactory $itemFactory
    ) {
        $this->resource = $resource;
        $this->itemFactory = $itemFactory;
    }

    /**
     * @inheritDoc
     */
    public function save(ItemInterface $item)
    {
        try {
            $this->resource->save($item);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __('Could not save the item: %1', $exception->getMessage())
            );
        }
        return $item;
    }

    /**
     * @inheritDoc
     */
    public function getById($entityId)
    {
        $item = $this->itemFactory->create();
        $this->resource->load($item, $entityId);
        if (!$item->getEntityId()) {
            throw new NoSuchEntityException(__('Item with id "%1" does not exist.', $entityId));
        }
        return $item;
    }

    /**
     * @inheritDoc
     */
    public function delete(ItemInterface $item)
    {
        try {
            $this->resource->delete($item);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(
                __('Could not delete the item: %1', $exception->getMessage())
            );
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById($entityId)
    {
        return $this->delete($this->getById($entityId));
    }
}
