<?php
// Generated Code Do Not Modify
namespace taghelpers;

class ValidationViewHelper extends \taghelpers\ViewHelper implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public $viewInterface = null;
    public static $jci_ValidationViewHelper = false;

    public static function jclinit() {
        if (self::$jci_ValidationViewHelper) {
            return;
        }
        self::$jci_ValidationViewHelper = true;
    }

    public function initFields_ValidationViewHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ValidationViewHelper_2($hashMap, $pageContext) {
        $this->jinit_ViewHelper_2($hashMap, $pageContext);
        $this->initFields_ValidationViewHelper();
        $this->viewInterface = $this->getViewObject_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function isValid_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
                $this->logUtil->putF_3('Started', $this, $this->commonStrings->IS_VALID);
            }
            return $this->viewInterface->isValid_0();
        } catch (\Throwable $jxN69628) {
            $jcN69628 = \JR::caught($jxN69628);
            if (($jcN69628 instanceof \java\lang\Exception)) {
                $e = $jcN69628;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN69628;
            }
        }
    }
    public function validationInfo_0() {
        try {
            return $this->viewInterface->validationInfo_0();
        } catch (\Throwable $jxN69999) {
            $jcN69999 = \JR::caught($jxN69999);
            if (($jcN69999 instanceof \java\lang\Exception)) {
                $e = $jcN69999;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'validationInfo()', $e);
            }
            return 'Unknown Validation Error';
            } else {
                throw $jxN69999;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        try {
            return $this->viewInterface->toValidationInfoDoc_0();
        } catch (\Throwable $jxN70229) {
            $jcN70229 = \JR::caught($jxN70229);
            if (($jcN70229 instanceof \java\lang\Exception)) {
                $e = $jcN70229;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'toValidationInfoDoc()', $e);
            }
            return null;
            } else {
                throw $jxN70229;
            }
        }
    }
    public function toValidationInfoNode_1($document) {
        try {
            return $this->viewInterface->toValidationInfoNode_1($document);
        } catch (\Throwable $jxN70458) {
            $jcN70458 = \JR::caught($jxN70458);
            if (($jcN70458 instanceof \java\lang\Exception)) {
                $e = $jcN70458;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'toValidationInfoNode()', $e);
            }
            return null;
            } else {
                throw $jxN70458;
            }
        }
    }
}

\taghelpers\ValidationViewHelper::jclinit();

