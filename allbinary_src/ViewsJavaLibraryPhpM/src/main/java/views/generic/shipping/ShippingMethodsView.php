<?php
// Generated Code Do Not Modify
namespace views\generic\shipping;

class ShippingMethodsView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $shippingMethods = null;
    public $storeFrontInterface = null;
    public static $jci_ShippingMethodsView = false;

    public static function jclinit() {
        if (self::$jci_ShippingMethodsView) {
            return;
        }
        self::$jci_ShippingMethodsView = true;
    }

    public function initFields_ShippingMethodsView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ShippingMethodsView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_ShippingMethodsView();
        $this->storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->getTransformInfoInterface_0()->getStoreName_0());
        $this->shippingMethods = (new \org\allbinary\business\user\commerce\shipping\ShippingMethods())->jinit_ShippingMethods_2($this->abeClientInformation, $this->storeFrontInterface);
        return $this;
    }
    public function toXmlNode_1($document) {
        try {
            $shippingMethodsNode = $document->createElement_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodsData::$SHIPPINGMETHODSORDERSUMMARIES);
            $order = $this->getWeblisketSession_0()->getOrder_0();
            $basket = $this->getWeblisketSession_0()->getOrder_0()->getBasket_0();
            $shippingAddressesEntityInterface = \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntityFactory::getInstance_0()->getInstance_1($this->getWeblisketSession_0()->getUserName_0());
            $streetAddress = $shippingAddressesEntityInterface->getDefault_0();
            $shippingVector = $this->shippingMethods->get_0();
            $size = $shippingVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $shippingMethodNode = $document->createElement_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodsData::$SHIPPINGMETHODORDERSUMMARY);
                $shipping = $shippingVector->get_1($index);
                $shippingView = $shipping;
                $shippingMethodNode->appendChild_1($shippingView->toXmlNode_1($document));
                $shippingCost = $shipping->getCost_1($order);
                $subTotal = $basket->getSubTotal_0();
                $taxRate = \org\allbinary\business\user\commerce\money\tax\TaxFactory::getInstance_0()->getInstance_2($this->abeClientInformation, $this->storeFrontInterface)->getTaxRate_2($streetAddress, $this->storeFrontInterface);
                $tax = (new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_0();
                $total = (new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_0();
                $total->add_1($shippingCost->toString_0());
                $total->add_1($subTotal->toString_0());
                $tax->add_1($total->toString_0());
                $tax->multiply_1($taxRate);
                $total->add_1($tax->toString_0());
                $shippingMethodNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\shipping\ShippingMethodsData::$SHIPPINGCOST, $shippingCost->toString_0()));
                $shippingMethodNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\shipping\ShippingMethodsData::$TAXRATE, \JN::toString_0($taxRate)));
                $shippingMethodNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\shipping\ShippingMethodsData::$SUBTOTAL, $subTotal->toString_0()));
                $shippingMethodNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\shipping\ShippingMethodsData::$TAX, $tax->toString_0()));
                $shippingMethodNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\shipping\ShippingMethodsData::$TOTAL, $total->toString_0()));
                $shippingMethodNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\entry\EntryData::getInstance_0()->DEFAULT, $this->shippingMethods->getDefault_0()->getName_0()));
                $shippingMethodsNode->appendChild_1($shippingMethodNode);
            }
            return $shippingMethodsNode;
        } catch (\Throwable $jxN73374) {
            $jcN73374 = \JR::caught($jxN73374);
            if (($jcN73374 instanceof \java\lang\Exception)) {
                $e = $jcN73374;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN73374;
            }
        }
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this);
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN75356) {
            $jcN75356 = \JR::caught($jxN75356);
            if (($jcN75356 instanceof \java\lang\Exception)) {
                $e = $jcN75356;
            $error = 'Failed to view ShippingMethods';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            return $error;
            } else {
                throw $jxN75356;
            }
        }
    }
}

\views\generic\shipping\ShippingMethodsView::jclinit();

