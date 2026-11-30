<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\css\property\font;

class FontFamilyValidation extends \org\allbinary\logic\visual\dhtml\style\css\property\font\FontFamilyView implements \org\allbinary\logic\control\validate\ValidationInterface {
    public $logUtil = null;
    public static $jci_FontFamilyValidation = false;

    public static function jclinit() {
        if (self::$jci_FontFamilyValidation) {
            return;
        }
        self::$jci_FontFamilyValidation = true;
    }

    public function initFields_FontFamilyValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_FontFamilyValidation_0() {
        $this->jinit_FontFamilyView_0();
        $this->initFields_FontFamilyValidation();
        return $this;
    }
    public function jinit_FontFamilyValidation_1($node) {
        $this->jinit_FontFamilyView_1($node);
        $this->initFields_FontFamilyValidation();
        return $this;
    }
    public function isValid_0() {
        try {
            $valid = true;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('FontFamilyValidation', $this, $this->commonStrings->IS_VALID);
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('CssValidation: ' . \JR::str($valid)), $this, $this->commonStrings->IS_VALID);
            }
            return $valid;
        } catch (\Throwable $jxN69239) {
            $jcN69239 = \JR::caught($jxN69239);
            if (($jcN69239 instanceof \java\lang\Exception)) {
                $e = $jcN69239;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate data', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN69239;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Css Font Family Property Validation Error');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN69769) {
            $jcN69769 = \JR::caught($jxN69769);
            if (($jcN69769 instanceof \java\lang\Exception)) {
                $e = $jcN69769;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation info error', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Data';
            } else {
                throw $jxN69769;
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

\org\allbinary\logic\visual\dhtml\style\css\property\font\FontFamilyValidation::jclinit();

