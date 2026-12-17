<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\hedges\header;

class TopBarView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $heading = null;
    public static $jci_TopBarView = false;

    public static function jclinit() {
        if (self::$jci_TopBarView) {
            return;
        }
        self::$jci_TopBarView = true;
    }

    public function initFields_TopBarView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TopBarView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_TopBarView();
        return $this;
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this);
    }
    public function toXmlNode_1($document) {
        try {
            return $this->heading->toXmlNode_1($document);
        } catch (\Throwable $jxN71719) {
            $jcN71719 = \JR::caught($jxN71719);
            if (($jcN71719 instanceof \java\lang\Exception)) {
                $e = $jcN71719;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71719;
            }
        }
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN71991) {
            $jcN71991 = \JR::caught($jxN71991);
            if (($jcN71991 instanceof \java\lang\Exception)) {
                $e = $jcN71991;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71991;
            }
        }
    }
}

\views\business\context\modules\storefront\customizer\hedges\header\TopBarView::jclinit();

