<?php
// Generated Code Do Not Modify
namespace views\generic\address\billing;

class BillingAddressesView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $request = null;
    public $streetAddresses = null;
    public static $jci_BillingAddressesView = false;

    public static function jclinit() {
        if (self::$jci_BillingAddressesView) {
            return;
        }
        self::$jci_BillingAddressesView = true;
    }

    public function initFields_BillingAddressesView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BillingAddressesView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_BillingAddressesView();
        $httpTransformInfoInterface = $this->getTransformInfoInterface_0();
        $this->request = $httpTransformInfoInterface->getPageContext_0()->getRequest_0();
        return $this;
    }
    public function getRequest_0() {
        return $this->request;
    }
    public function toXmlNode_1($document) {
        try {
            $billingAddressesNode = $document->createElement_1(\org\allbinary\business\user\address\BillingAddressData::$MULTIPLE);
            $size = $this->streetAddresses->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $streetAddress = $this->streetAddresses->get_1($index);
                $billingAddressesNode->appendChild_1($streetAddress->toXmlNode_1($document));
            }
            $billingAddressesNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\address\StreetAddressData::$NUMBEROFADDRESSES, \JN::toString_0(\JR::box('Integer', $this->streetAddresses->size_0()))));
            return $billingAddressesNode;
        } catch (\Throwable $jxN71263) {
            $jcN71263 = \JR::caught($jxN71263);
            if (($jcN71263 instanceof \java\lang\Exception)) {
                $e = $jcN71263;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            return null;
            } else {
                throw $jxN71263;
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
        } catch (\Throwable $jxN71962) {
            $jcN71962 = \JR::caught($jxN71962);
            if (($jcN71962 instanceof \java\lang\Exception)) {
                $e = $jcN71962;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71962;
            }
        }
    }
}

\views\generic\address\billing\BillingAddressesView::jclinit();

