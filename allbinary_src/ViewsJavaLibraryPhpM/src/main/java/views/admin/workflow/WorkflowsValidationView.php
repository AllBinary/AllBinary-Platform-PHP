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
        } catch (\Throwable $jxN70139) {
            $jcN70139 = \JR::caught($jxN70139);
            if (($jcN70139 instanceof \java\lang\Exception)) {
                $e = $jcN70139;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70139;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Please Contact Administrator');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70374) {
            $jcN70374 = \JR::caught($jxN70374);
            if (($jcN70374 instanceof \java\lang\Exception)) {
                $e = $jcN70374;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN70374;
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

