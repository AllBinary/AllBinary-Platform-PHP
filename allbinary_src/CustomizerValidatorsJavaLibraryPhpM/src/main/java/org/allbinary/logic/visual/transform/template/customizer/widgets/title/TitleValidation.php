<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template\customizer\widgets\title;

class TitleValidation extends \org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleView implements \org\allbinary\logic\control\validate\ValidationInterface {
    public $logUtil = null;
    public static $jci_TitleValidation = false;

    public static function jclinit() {
        if (self::$jci_TitleValidation) {
            return;
        }
        self::$jci_TitleValidation = true;
    }

    public function initFields_TitleValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TitleValidation_0() {
        $this->jinit_TitleView_0();
        $this->initFields_TitleValidation();
        return $this;
    }
    public function jinit_TitleValidation_1_Node($node) {
        $this->jinit_TitleView_1($node);
        $this->initFields_TitleValidation();
        return $this;
    }
    public function jinit_TitleValidation_1_HashMap($hashMap) {
        $this->jinit_TitleView_1($hashMap);
        $this->initFields_TitleValidation();
        return $this;
    }
    public function isValid_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('TitleValidation', $this, $this->commonStrings->IS_VALID);
            }
            $valid = true;
            if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($this->getTitle_0(), 1, \org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleData::getInstance_0()->MAXLEN))) {
                $valid = false;
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('TitleValidation: ' . \JR::str($valid)), $this, $this->commonStrings->IS_VALID);
            }
            return $valid;
        } catch (\Throwable $jxN69625) {
            $jcN69625 = \JR::caught($jxN69625);
            if (($jcN69625 instanceof \java\lang\Exception)) {
                $e = $jcN69625;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN69625;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Title is not valid.');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70251) {
            $jcN70251 = \JR::caught($jxN70251);
            if (($jcN70251 instanceof \java\lang\Exception)) {
                $e = $jcN70251;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN70251;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function jinit_TitleValidation_1($a1) {
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_TitleValidation_1_Node($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_TitleValidation_1_HashMap($a1);
        }
        return $this->jinit_TitleValidation_1_Node($a1);
    }
}

\org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleValidation::jclinit();

