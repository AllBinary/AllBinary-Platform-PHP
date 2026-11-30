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
        } catch (\Throwable $jxN71183) {
            $jcN71183 = \JR::caught($jxN71183);
            if (($jcN71183 instanceof \java\lang\Exception)) {
                $e = $jcN71183;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71183;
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
        } catch (\Throwable $jxN71686) {
            $jcN71686 = \JR::caught($jxN71686);
            if (($jcN71686 instanceof \java\lang\Exception)) {
                $e = $jcN71686;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN71686;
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

