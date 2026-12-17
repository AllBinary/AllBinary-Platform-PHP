<?php
// Generated Code Do Not Modify
namespace views\admin\workflow;

class AddValidationView extends \views\admin\workflow\WorkFlowView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public $abeClientInformation = null;
    public static $jci_AddValidationView = false;

    public static function jclinit() {
        if (self::$jci_AddValidationView) {
            return;
        }
        self::$jci_AddValidationView = true;
    }

    public function initFields_AddValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        return $this;
    }
    public function jinit_AddValidationView_1($transformInfoInterface) {
        $this->jinit_WorkFlowView_1($transformInfoInterface);
        $this->initFields_AddValidationView();
        $this->workFlowInterface = \org\allbinary\logic\control\workflow\NewWorkFlowFactory::getInstance_0()->getInstance_3($this->abeClientInformation, $this->getPropertiesHashMap_0(), $this->getPageContext_0());
        return $this;
    }
    public function isValid_0() {
        try {
            return true;
        } catch (\Throwable $jxN73079) {
            $jcN73079 = \JR::caught($jxN73079);
            if (($jcN73079 instanceof \java\lang\Exception)) {
                $e = $jcN73079;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN73079;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ((\org\allbinary\data\tables\workflow\WorkFlowEntityFactory::getInstance_0()->create2_0()->get_2($this->workFlowInterface->getName_0(), $this->getTransformInfoInterface_0()->getStoreName_0()) !== null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('Workflow already exist', $this, 'validationInfo()');
                }
                $stringBuffer->append_1('The WorkFlow name you selected is already in use.<br/>  Please select another Name.<br />');
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN73318) {
            $jcN73318 = \JR::caught($jxN73318);
            if (($jcN73318 instanceof \java\lang\Exception)) {
                $e = $jcN73318;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN73318;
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

\views\admin\workflow\AddValidationView::jclinit();

