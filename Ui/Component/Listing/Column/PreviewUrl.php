<?php

namespace Magepow\Preview\Ui\Component\Listing\Column;

use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magepow\Preview\Model\ProductPreview;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\ObjectManager;

class PreviewUrl extends Column
{

    private function disablePreview($item)
    {
        return $item['status'] == Status::STATUS_DISABLED
            || $item['visibility'] == Visibility::VISIBILITY_NOT_VISIBLE;
    }

    /**
     * @var ProductPreview
     */
    protected $productPreview;

    /**
     * @var ProductRepositoryInterface
     */
    protected $productRepository;

    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        ProductRepositoryInterface $productRepository,
        StoreManagerInterface $storeManager,
        array $components = [],
        array $data = [],
        ?ProductPreview $productPreview = null
    ) {
        $this->productRepository = $productRepository;
        $this->storeManager = $storeManager;

        $this->productPreview = $productPreview ?: ObjectManager::getInstance()->get(ProductPreview::class);

        parent::__construct($context, $uiComponentFactory, $components, $data);
    }
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as &$item) {
                if (isset($item['entity_id']) && !$this->disablePreview($item)) {
                    $name = $this->getData('name');
                    $productId = $item['entity_id'];
                    $storeId   = (int) $this->getContext()->getRequestParam('store');
                    $productURL = $this->productPreview->getUrlById($productId, $storeId);
                    if (!$productURL) {
                        continue;
                    }
                    $item[$name] = html_entity_decode('<a target="_blank" class="product_preview_' . $productId . '" href="' . $productURL . '">' . __('Preview') . '</a><script>document.querySelector(".product_preview_' . $productId . '").addEventListener("click", function (e) {e.stopPropagation();});</script>');
                }
            }
        }
        return $dataSource;
    }
}