<?php
// Generated Code Do Not Modify
namespace views\generic\address\billing;

class BillingAddressView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $request = null;
    public $streetAddress = null;
    public static $jci_BillingAddressView = false;

    public static function jclinit() {
        if (self::$jci_BillingAddressView) {
            return;
        }
        self::$jci_BillingAddressView = true;
    }

    public function initFields_BillingAddressView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BillingAddressView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_BillingAddressView();
        $this->request = $this->getPageContext_0()->getRequest_0();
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
        } catch (\Throwable $jxN71823) {
            $jcN71823 = \JR::caught($jxN71823);
            if (($jcN71823 instanceof \java\lang\Exception)) {
                $e = $jcN71823;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71823;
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
        } catch (\Throwable $jxN72289) {
            $jcN72289 = \JR::caught($jxN72289);
            if (($jcN72289 instanceof \java\lang\Exception)) {
                $e = $jcN72289;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN72289;
            }
        }
    }
}

\views\generic\address\billing\BillingAddressView::jclinit();

