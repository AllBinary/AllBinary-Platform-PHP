<?php
// Generated Code Do Not Modify
namespace views\generic\address\shipping;

class ShippingAddressView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $request = null;
    public $streetAddress = null;
    public static $jci_ShippingAddressView = false;

    public static function jclinit() {
        if (self::$jci_ShippingAddressView) {
            return;
        }
        self::$jci_ShippingAddressView = true;
    }

    public function initFields_ShippingAddressView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ShippingAddressView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_ShippingAddressView();
        $httpTransformInfoInterface = $this->getTransformInfoInterface_0();
        $this->request = $httpTransformInfoInterface->getPageContext_0()->getRequest_0();
        return $this;
    }
    public function getRequest_0() {
        return $this->request;
    }
    public function toXmlNode_1($document) {
        try {
            $formNode = $document->createElement_1(\org\allbinary\business\user\address\StreetAddressData::$FORM);
            $formNode->appendChild_1($this->streetAddress->toXmlNode_1($document));
            return $formNode;
        } catch (\Throwable $jxN70745) {
            $jcN70745 = \JR::caught($jxN70745);
            if (($jcN70745 instanceof \java\lang\Exception)) {
                $e = $jcN70745;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70745;
            }
        }
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this);
        $this->addDomNodeInterface_1((new \views\generic\address\StatesView())->jinit_StatesView_0());
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN71211) {
            $jcN71211 = \JR::caught($jxN71211);
            if (($jcN71211 instanceof \java\lang\Exception)) {
                $e = $jcN71211;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71211;
            }
        }
    }
}

\views\generic\address\shipping\ShippingAddressView::jclinit();

