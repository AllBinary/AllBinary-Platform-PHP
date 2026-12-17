<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\globals;

class GlobalsView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $globalsValidation = null;
    public static $jci_GlobalsView = false;

    public static function jclinit() {
        if (self::$jci_GlobalsView) {
            return;
        }
        self::$jci_GlobalsView = true;
    }

    public function initFields_GlobalsView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GlobalsView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_GlobalsView();
        $this->globalsValidation = (new \org\allbinary\logic\visual\transform\template\customizer\includes\globals\GlobalsValidation())->jinit_GlobalsValidation_1($this->getWeblisketSession_0()->getStoreName_0());
        return $this;
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this->globalsValidation);
    }
    public function toXmlNode_1($document) {
        try {
            return $this->globalsValidation->toXmlNode_1($document);
        } catch (\Throwable $jxN71954) {
            $jcN71954 = \JR::caught($jxN71954);
            if (($jcN71954 instanceof \java\lang\Exception)) {
                $e = $jcN71954;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71954;
            }
        }
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN72226) {
            $jcN72226 = \JR::caught($jxN72226);
            if (($jcN72226 instanceof \java\lang\Exception)) {
                $e = $jcN72226;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN72226;
            }
        }
    }
}

\views\business\context\modules\storefront\customizer\includes\globals\GlobalsView::jclinit();

