<?php
// Generated Code Do Not Modify
namespace views\admin\workflow;

class WorkFlowsView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $workFlowsVector = null;
    public static $jci_WorkFlowsView = false;

    public static function jclinit() {
        if (self::$jci_WorkFlowsView) {
            return;
        }
        self::$jci_WorkFlowsView = true;
    }

    public function initFields_WorkFlowsView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_WorkFlowsView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_WorkFlowsView();
        $this->workFlowsVector = \org\allbinary\data\tables\workflow\WorkFlowEntityFactory::getInstance_0()->create2_0()->get_1($this->getWeblisketSession_0()->getStoreName_0());
        return $this;
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this);
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN71380) {
            $jcN71380 = \JR::caught($jxN71380);
            if (($jcN71380 instanceof \java\lang\Exception)) {
                $e = $jcN71380;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71380;
            }
        }
    }
    public function toXmlNode_1($document) {
        try {
            $node = $document->createElement_1(\org\allbinary\logic\control\workflow\WorkFlowData::getInstance_0()->WORKFLOWS);
            $size = $this->workFlowsVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $workFlowInterface = $this->workFlowsVector->get_1($index);
            }
            return $node;
        } catch (\Throwable $jxN71628) {
            $jcN71628 = \JR::caught($jxN71628);
            if (($jcN71628 instanceof \java\lang\Exception)) {
                $e = $jcN71628;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'toXmlNode()', $e);
            }
            return null;
            } else {
                throw $jxN71628;
            }
        }
    }
}

\views\admin\workflow\WorkFlowsView::jclinit();

