<?php

namespace Magepow\Preview\Model;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product as ProductResource;
use Magento\Store\Model\StoreManagerInterface;

class ProductPreview
{
    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var ProductRepositoryInterface
     */
    protected $productRepository;

    /**
     * @var ProductResource
     */
    protected $productResource;

    public function __construct(
        StoreManagerInterface $storeManager,
        ProductRepositoryInterface $productRepository,
        ProductResource $productResource
    ) {
        $this->storeManager = $storeManager;
        $this->productRepository = $productRepository;
        $this->productResource = $productResource;
    }

    /**
     * @param Product $product
     * @param int $storeId
     * @return string|null
     */
    public function getUrl(Product $product, $storeId)
    {
        return $this->getUrlForWebsites($product->getId(), $product->getWebsiteIds(), $storeId);
    }

    /**
     * @param int $productId
     * @param int $storeId
     * @return string|null
     */
    public function getUrlById($productId, $storeId)
    {
        return $this->getUrlForWebsites($productId, $this->productResource->getWebsiteIds($productId), $storeId);
    }

    private function getUrlForWebsites($productId, array $websiteIds, $storeId)
    {
        $stores = [];
        foreach ($this->storeManager->getStores() as $store) {
            if ($store->getIsActive() && in_array($store->getWebsiteId(), $websiteIds)) {
                $stores[$store->getId()] = $store;
            }
        }
        if (!$stores) {
            return null;
        }
        if ($storeId && !isset($stores[$storeId])) {
            return null;
        }
        if (!$storeId) {
            $defaultStore = $this->storeManager->getDefaultStoreView();
            $storeId = $defaultStore && isset($stores[$defaultStore->getId()])
                ? $defaultStore->getId() : key($stores);
        }
        $previewProduct = clone $this->productRepository->getById($productId, false, $storeId);
        if ($previewProduct->getStatus() == Status::STATUS_DISABLED
            || $previewProduct->getVisibility() == Visibility::VISIBILITY_NOT_VISIBLE) {
            return null;
        }
        $previewProduct->setStoreId($storeId);
        $previewProduct->unsetData('request_path');
        $previewProduct->unsetData('url_data_object');

        $url = $previewProduct->getUrlModel()->getUrlInStore(
            $previewProduct,
            ['_escape' => true, '_scope' => $storeId, '_ignore_category' => true]
        );

        return $previewProduct->getRequestPath() ? $url : null;
    }
}
