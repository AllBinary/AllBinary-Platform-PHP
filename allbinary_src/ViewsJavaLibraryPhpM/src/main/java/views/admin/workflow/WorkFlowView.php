<?php
// Generated Code Do Not Modify
namespace views\admin\workflow;

class WorkFlowView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $workFlowInterface = null;
    public static $jci_WorkFlowView = false;

    public static function jclinit() {
        if (self::$jci_WorkFlowView) {
            return;
        }
        self::$jci_WorkFlowView = true;
    }

    public function initFields_WorkFlowView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_WorkFlowView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_WorkFlowView();
        return $this;
    }
    public function toXmlNode_1($document) {
        try {
            return null;
        } catch (\Throwable $jxN70209) {
            $jcN70209 = \JR::caught($jxN70209);
            if (($jcN70209 instanceof \java\lang\Exception)) {
                $e = $jcN70209;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'toXmlNode()', $e);
            }
            return null;
            } else {
                throw $jxN70209;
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
        } catch (\Throwable $jxN70501) {
            $jcN70501 = \JR::caught($jxN70501);
            if (($jcN70501 instanceof \java\lang\Exception)) {
                $e = $jcN70501;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70501;
            }
        }
    }
}

\views\admin\workflow\WorkFlowView::jclinit();

