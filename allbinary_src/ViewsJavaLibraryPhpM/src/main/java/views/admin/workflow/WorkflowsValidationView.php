<?php
// Generated Code Do Not Modify
namespace views\admin\workflow;

class WorkflowsValidationView extends \views\admin\workflow\WorkFlowsView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_WorkflowsValidationView = false;

    public static function jclinit() {
        if (self::$jci_WorkflowsValidationView) {
            return;
        }
        self::$jci_WorkflowsValidationView = true;
    }

    public function initFields_WorkflowsValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_WorkflowsValidationView_1($transformInfoInterface) {
        $this->jinit_WorkFlowsView_1($transformInfoInterface);
        $this->initFields_WorkflowsValidationView();
        return $this;
    }
    public function isValid_0() {
        try {
            return true;
        } catch (\Throwable $jxN71313) {
            $jcN71313 = \JR::caught($jxN71313);
            if (($jcN71313 instanceof \java\lang\Exception)) {
                $e = $jcN71313;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71313;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Please Contact Administrator');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN71548) {
            $jcN71548 = \JR::caught($jxN71548);
            if (($jcN71548 instanceof \java\lang\Exception)) {
                $e = $jcN71548;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN71548;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\admin\workflow\WorkflowsValidationView::jclinit();

