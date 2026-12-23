<?php

namespace Magepow\Preview\Block\Adminhtml\Helper\Category\Product;

use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magepow\Preview\Model\ProductPreview;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\ObjectManager;

class PreviewUrl extends \Magento\Backend\Block\Widget\Grid\Column\Renderer\AbstractRenderer
{

    /**
     * @var ProductPreview
     */
    protected $productPreview;

    /**
     * @var ProductRepositoryInterface
     */
    protected $productRepository;

    /**
     * Store manager.
     *
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $storeManager;

    /**
     * [__construct description].
     *
     * @param \Magento\Backend\Block\Context $context
     * @param StoreManagerInterface          $storeManager
     * @param ProductRepositoryInterface     $productRepository
     * @param array                          $data
     */
    public function __construct(
        \Magento\Backend\Block\Context $context,
        StoreManagerInterface $storeManager,
        ProductRepositoryInterface $productRepository,
        array $data = [],
        ?ProductPreview $productPreview = null
    ) {
        $this->productPreview = $productPreview ?: ObjectManager::getInstance()->get(ProductPreview::class);

        parent::__construct($context, $data);
        $this->storeManager = $storeManager;
        $this->productRepository  = $productRepository;
    }

    /**
     * Render action.
     *
     * @param \Magento\Framework\DataObject $row
     *
     * @return string
     */
    public function render(\Magento\Framework\DataObject $row)
    {
        $storeId = $this->getRequest()->getParam('store');
        $productId = $row->getId();  
        if ($this->disablePreview($row)) {
            return '';
        }
        $productURL = $this->productPreview->getUrlById($productId, (int) $storeId);
        if (!$productURL) {
            return '';
        }
        return html_entity_decode('<a target="_blank" class="product_preview_' . $productId . '" href="' . $productURL . '">' . __('Preview') . '</a><script>document.querySelector(".product_preview_' . $productId . '").addEventListener("click", function (e) {e.stopPropagation();});</script>');
    }

    private function disablePreview($item)
    {
        return $item['status'] == Status::STATUS_DISABLED
            || $item['visibility'] == Visibility::VISIBILITY_NOT_VISIBLE;
    }

}
