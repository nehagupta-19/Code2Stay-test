<?php
/**
 * Copyright © Vendor. All rights reserved.
 */
declare(strict_types=1);

namespace Vendor\Test\Controller\Adminhtml\Items;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Controller\Result\Json;
use Magento\Ui\Component\MassAction\Filter;
use Vendor\Test\Model\ResourceModel\Item\CollectionFactory;
use Vendor\Test\Api\ItemRepositoryInterface;
use Psr\Log\LoggerInterface;

class MassFollowUp extends Action
{
    /**
     * Authorization level
     */
    const ADMIN_RESOURCE = 'Vendor_Test::items';

    /**
     * @var Filter
     */
    protected $filter;

    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * @var ItemRepositoryInterface
     */
    protected $itemRepository;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @param Context $context
     * @param Filter $filter
     * @param CollectionFactory $collectionFactory
     * @param ItemRepositoryInterface $itemRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        Context $context,
        Filter $filter,
        CollectionFactory $collectionFactory,
        ItemRepositoryInterface $itemRepository,
        LoggerInterface $logger
    ) {
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;
        $this->itemRepository = $itemRepository;
        $this->logger = $logger;
        parent::__construct($context);
    }

    /**
     * Execute action
     *
     * @return \Magento\Backend\Model\View\Result\Redirect
     */
    public function execute()
    {
        try {
            $followUpDate = $this->getRequest()->getParam('follow_up_date');
            
            if (!$followUpDate) {
                $this->messageManager->addErrorMessage(__('Please select a follow up date.'));
                return $this->resultFactory->create(ResultFactory::TYPE_REDIRECT)->setPath('*/*/index');
            }

            // Validate date format
            $dateTime = \DateTime::createFromFormat('Y-m-d', $followUpDate);
            if (!$dateTime || $dateTime->format('Y-m-d') !== $followUpDate) {
                $this->messageManager->addErrorMessage(__('Invalid date format. Please use YYYY-MM-DD format.'));
                return $this->resultFactory->create(ResultFactory::TYPE_REDIRECT)->setPath('*/*/index');
            }

            $collection = $this->filter->getCollection($this->collectionFactory->create());
            $collectionSize = $collection->getSize();
            
            if ($collectionSize == 0) {
                $this->messageManager->addWarningMessage(__('No items selected.'));
                return $this->resultFactory->create(ResultFactory::TYPE_REDIRECT)->setPath('*/*/index');
            }

            $updatedCount = 0;
            $errorCount = 0;

            foreach ($collection as $item) {
                try {
                    $item->setFollowUpDate($followUpDate);
                    $this->itemRepository->save($item);
                    $updatedCount++;
                } catch (\Exception $e) {
                    $errorCount++;
                    $this->logger->error(
                        'Error updating item ' . $item->getEntityId() . ': ' . $e->getMessage()
                    );
                }
            }

            if ($updatedCount > 0) {
                $this->messageManager->addSuccessMessage(
                    __('A total of %1 record(s) have been updated with follow up date %2.', 
                        $updatedCount, 
                        $followUpDate
                    )
                );
            }

            if ($errorCount > 0) {
                $this->messageManager->addErrorMessage(
                    __('%1 record(s) failed to update.', $errorCount)
                );
            }

        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(
                __('An error occurred while updating records: %1', $e->getMessage())
            );
            $this->logger->critical($e);
        }

        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        return $resultRedirect->setPath('*/*/index');
    }
}
