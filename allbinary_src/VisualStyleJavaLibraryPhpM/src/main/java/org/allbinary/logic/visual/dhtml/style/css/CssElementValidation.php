<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\css;

class CssElementValidation extends \org\allbinary\logic\visual\dhtml\style\css\CssElementView implements \org\allbinary\logic\control\validate\ValidationInterface {
    public $logUtil = null;
    public static $jci_CssElementValidation = false;

    public static function jclinit() {
        if (self::$jci_CssElementValidation) {
            return;
        }
        self::$jci_CssElementValidation = true;
    }

    public function initFields_CssElementValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CssElementValidation_0() {
        $this->jinit_CssElementView_0();
        $this->initFields_CssElementValidation();
        return $this;
    }
    public function jinit_CssElementValidation_1($node) {
        $this->jinit_CssElementView_1($node);
        $this->initFields_CssElementValidation();
        return $this;
    }
    public function isValid_0() {
        try {
            $valid = true;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('CssElementValidation', $this, $this->commonStrings->IS_VALID);
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('CssElementValidation: ' . \JR::str($valid)), $this, $this->commonStrings->IS_VALID);
            }
            return $valid;
        } catch (\Throwable $jxN70365) {
            $jcN70365 = \JR::caught($jxN70365);
            if (($jcN70365 instanceof \java\lang\Exception)) {
                $e = $jcN70365;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate data', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70365;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->getValue_0());
            $stringBuffer->append_1(' Css Style is not valid.');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70884) {
            $jcN70884 = \JR::caught($jxN70884);
            if (($jcN70884 instanceof \java\lang\Exception)) {
                $e = $jcN70884;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation info error', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Data';
            } else {
                throw $jxN70884;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
}

\org\allbinary\logic\visual\dhtml\style\css\CssElementValidation::jclinit();

