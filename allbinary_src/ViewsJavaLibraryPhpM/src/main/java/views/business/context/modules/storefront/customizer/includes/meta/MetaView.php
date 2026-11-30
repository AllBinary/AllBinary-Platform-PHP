<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\includes\meta;

class MetaView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $metasValidation = null;
    public static $jci_MetaView = false;

    public static function jclinit() {
        if (self::$jci_MetaView) {
            return;
        }
        self::$jci_MetaView = true;
    }

    public function initFields_MetaView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_MetaView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_MetaView();
        $this->metasValidation = (new \org\allbinary\logic\visual\transform\template\customizer\includes\meta\MetasValidation())->jinit_MetasValidation_1($this->getWeblisketSession_0()->getStoreName_0());
        return $this;
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this->metasValidation);
    }
    public function toXmlNode_1($document) {
        try {
            return $this->metasValidation->toXmlNode_1($document);
        } catch (\Throwable $jxN70785) {
            $jcN70785 = \JR::caught($jxN70785);
            if (($jcN70785 instanceof \java\lang\Exception)) {
                $e = $jcN70785;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70785;
            }
        }
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN71057) {
            $jcN71057 = \JR::caught($jxN71057);
            if (($jcN71057 instanceof \java\lang\Exception)) {
                $e = $jcN71057;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71057;
            }
        }
    }
}

\views\business\context\modules\storefront\customizer\includes\meta\MetaView::jclinit();

