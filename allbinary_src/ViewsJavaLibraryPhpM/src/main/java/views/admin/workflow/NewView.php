<?php
// Generated Code Do Not Modify
namespace views\admin\workflow;

class NewView extends \views\admin\workflow\WorkFlowView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public $abeClientInformation = null;
    public static $jci_NewView = false;

    public static function jclinit() {
        if (self::$jci_NewView) {
            return;
        }
        self::$jci_NewView = true;
    }

    public function initFields_NewView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        return $this;
    }
    public function jinit_NewView_1($transformInfoInterface) {
        $this->jinit_WorkFlowView_1($transformInfoInterface);
        $this->initFields_NewView();
        $httpTransformInfoInterface = $this->getTransformInfoInterface_0();
        $this->workFlowInterface = \org\allbinary\logic\control\workflow\NewWorkFlowFactory::getInstance_0()->getInstance_2($this->abeClientInformation, $httpTransformInfoInterface->getPropertiesHashMap_0()->get_1(\org\allbinary\business\DynamicObjectData::$NAME));
        return $this;
    }
    public function isValid_0() {
        try {
            return true;
        } catch (\Throwable $jxN72534) {
            $jcN72534 = \JR::caught($jxN72534);
            if (($jcN72534 instanceof \java\lang\Exception)) {
                $e = $jcN72534;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN72534;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Please Contact Administrator');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN72769) {
            $jcN72769 = \JR::caught($jxN72769);
            if (($jcN72769 instanceof \java\lang\Exception)) {
                $e = $jcN72769;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN72769;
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

\views\admin\workflow\NewView::jclinit();

