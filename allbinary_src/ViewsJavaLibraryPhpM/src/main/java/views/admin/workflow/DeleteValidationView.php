<?php
// Generated Code Do Not Modify
namespace views\admin\workflow;

class DeleteValidationView extends \views\admin\workflow\WorkFlowView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public $workFlowName = null;
    public static $jci_DeleteValidationView = false;

    public static function jclinit() {
        if (self::$jci_DeleteValidationView) {
            return;
        }
        self::$jci_DeleteValidationView = true;
    }

    public function initFields_DeleteValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_DeleteValidationView_1($transformInfoInterface) {
        $this->jinit_WorkFlowView_1($transformInfoInterface);
        $this->initFields_DeleteValidationView();
        $this->workFlowName = $this->getPageContext_0()->getRequest_0()->getParameter_1(\org\allbinary\logic\control\workflow\WorkFlowData::getInstance_0()->NAME);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Name: ' . \JR::s($this->workFlowName)), $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function isValid_0() {
        try {
            if (($this->workFlowName === null)) {
                return false;
            }
            if ((\org\allbinary\data\tables\workflow\WorkFlowEntityFactory::getInstance_0()->create2_0()->get_2($this->workFlowName, $this->getWeblisketSession_0()->getStoreName_0()) === null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('WorkFlow does not exist.', $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            return true;
        } catch (\Throwable $jxN72368) {
            $jcN72368 = \JR::caught($jxN72368);
            if (($jcN72368 instanceof \java\lang\Exception)) {
                $e = $jcN72368;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN72368;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if (($this->workFlowName === null)) {
                $stringBuffer->append_1('WorkFlow name is invalid<br />');
            }
            if ((\org\allbinary\data\tables\workflow\WorkFlowEntityFactory::getInstance_0()->create2_0()->get_2($this->workFlowName, $this->getWeblisketSession_0()->getStoreName_0()) === null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('WorkFlow does not exist.', $this, 'validationInfo()');
                }
                $stringBuffer->append_1('WorkFlow does not exist<br />');
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN72871) {
            $jcN72871 = \JR::caught($jxN72871);
            if (($jcN72871 instanceof \java\lang\Exception)) {
                $e = $jcN72871;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN72871;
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

\views\admin\workflow\DeleteValidationView::jclinit();

