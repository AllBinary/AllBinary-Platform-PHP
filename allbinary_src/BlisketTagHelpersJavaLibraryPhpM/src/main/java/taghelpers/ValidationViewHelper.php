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
        } catch (\Throwable $jxN70792) {
            $jcN70792 = \JR::caught($jxN70792);
            if (($jcN70792 instanceof \java\lang\Exception)) {
                $e = $jcN70792;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70792;
            }
        }
    }
    public function validationInfo_0() {
        try {
            return $this->viewInterface->validationInfo_0();
        } catch (\Throwable $jxN71163) {
            $jcN71163 = \JR::caught($jxN71163);
            if (($jcN71163 instanceof \java\lang\Exception)) {
                $e = $jcN71163;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'validationInfo()', $e);
            }
            return 'Unknown Validation Error';
            } else {
                throw $jxN71163;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        try {
            return $this->viewInterface->toValidationInfoDoc_0();
        } catch (\Throwable $jxN71393) {
            $jcN71393 = \JR::caught($jxN71393);
            if (($jcN71393 instanceof \java\lang\Exception)) {
                $e = $jcN71393;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'toValidationInfoDoc()', $e);
            }
            return null;
            } else {
                throw $jxN71393;
            }
        }
    }
    public function toValidationInfoNode_1($document) {
        try {
            return $this->viewInterface->toValidationInfoNode_1($document);
        } catch (\Throwable $jxN71622) {
            $jcN71622 = \JR::caught($jxN71622);
            if (($jcN71622 instanceof \java\lang\Exception)) {
                $e = $jcN71622;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'toValidationInfoNode()', $e);
            }
            return null;
            } else {
                throw $jxN71622;
            }
        }
    }
}

\taghelpers\ValidationViewHelper::jclinit();

