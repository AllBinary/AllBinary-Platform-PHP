<?php
// Generated Code Do Not Modify
namespace views\generic\address\shipping;

class ShippingAddressesView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $request = null;
    public $streetAddressList = null;
    public static $jci_ShippingAddressesView = false;

    public static function jclinit() {
        if (self::$jci_ShippingAddressesView) {
            return;
        }
        self::$jci_ShippingAddressesView = true;
    }

    public function initFields_ShippingAddressesView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ShippingAddressesView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_ShippingAddressesView();
        $httpTransformInfoInterface = $this->getTransformInfoInterface_0();
        $this->request = $httpTransformInfoInterface->getPageContext_0()->getRequest_0();
        return $this;
    }
    public function getRequest_0() {
        return $this->request;
    }
    public function toXmlNode_1($document) {
        try {
            $billingAddressesNode = $document->createElement_1(\org\allbinary\business\user\address\ShippingAddressData::$MULTIPLE);
            $size = $this->streetAddressList->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $streetAddress = $this->streetAddressList->get_1($index);
                $billingAddressesNode->appendChild_1($streetAddress->toXmlNode_1($document));
            }
            $billingAddressesNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\address\StreetAddressData::$NUMBEROFADDRESSES, \JN::toString_0(\JR::box('Integer', $this->streetAddressList->size_0()))));
            return $billingAddressesNode;
        } catch (\Throwable $jxN71253) {
            $jcN71253 = \JR::caught($jxN71253);
            if (($jcN71253 instanceof \java\lang\Exception)) {
                $e = $jcN71253;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71253;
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
        } catch (\Throwable $jxN71964) {
            $jcN71964 = \JR::caught($jxN71964);
            if (($jcN71964 instanceof \java\lang\Exception)) {
                $e = $jcN71964;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71964;
            }
        }
    }
}

\views\generic\address\shipping\ShippingAddressesView::jclinit();

