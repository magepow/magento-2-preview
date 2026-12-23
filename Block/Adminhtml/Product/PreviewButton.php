<?php

namespace Magepow\Preview\Block\Adminhtml\Product;

use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\UiComponent\Context;
use Magepow\Preview\Model\ProductPreview;
use Magento\Framework\App\ObjectManager;

class PreviewButton extends \Magento\Catalog\Block\Adminhtml\Product\Edit\Button\Generic
{

    /**
     * @var ProductPreview
     */
    protected $productPreview;

    public function __construct(Context $context, Registry $registry, ?ProductPreview $productPreview = null)
    {
        $this->productPreview = $productPreview ?: ObjectManager::getInstance()->get(ProductPreview::class);
        parent::__construct($context, $registry);
    }

    private function disablePreview()
    {
        return $this->getProduct()->getStatus() == Status::STATUS_DISABLED
            || $this->getProduct()->isReadonly()
            || $this->getProduct()->getVisibility() == Visibility::VISIBILITY_NOT_VISIBLE;
    }

    public function getButtonData()
    {
        if($this->disablePreview()){    
            return [];
        }
        $product = $this->getProduct();
        if($product){
            $previewUrl = $this->productPreview->getUrl(
                $product,
                (int) $this->context->getRequestParam('store')
            );
            if (!$previewUrl) {
                return [];
            }
            return [
                'label' => __('Preview'),
                'class' => 'action-secondary preview',
                // 'on_click' => "confirmSetLocation('Are you sure', '{$previewUrl}')",
                'on_click' => 'window.open( \'' . $previewUrl . '\')',
                'sort_order' => 10
            ];
        }
    }

}