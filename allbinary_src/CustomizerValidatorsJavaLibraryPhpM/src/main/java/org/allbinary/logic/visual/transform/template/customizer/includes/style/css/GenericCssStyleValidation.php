<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template\customizer\includes\style\css;

class GenericCssStyleValidation extends \org\allbinary\logic\control\validate\Validation implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public static $jci_GenericCssStyleValidation = false;

    public static function jclinit() {
        if (self::$jci_GenericCssStyleValidation) {
            return;
        }
        self::$jci_GenericCssStyleValidation = true;
    }

    public function initFields_GenericCssStyleValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GenericCssStyleValidation_0() {
        $this->jinit_Validation_0();
        $this->initFields_GenericCssStyleValidation();
        return $this;
    }
    public function jinit_GenericCssStyleValidation_1_Document($document) {
        $this->jinit_Validation_0();
        $this->initFields_GenericCssStyleValidation();
        $nodeList = $document->getElementsByTagName_1(\org\allbinary\logic\visual\dhtml\style\StylesData::getInstance_0()->NAME);
        return $this;
    }
    public function jinit_GenericCssStyleValidation_1_HashMap($hashMap) {
        $this->jinit_Validation_0();
        $this->initFields_GenericCssStyleValidation();
        $this->getFormData_1($hashMap);
        return $this;
    }
    public function getFormData_1($hashMap) {
    }
    public function isValid_0() {
        try {
            $isValid = true;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->IS_VALID);
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('End: ' . \JR::str($isValid)), $this, $this->commonStrings->IS_VALID);
            }
            return $isValid;
        } catch (\Throwable $jxN69843) {
            $jcN69843 = \JR::caught($jxN69843);
            if (($jcN69843 instanceof \java\lang\Exception)) {
                $e = $jcN69843;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN69843;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70373) {
            $jcN70373 = \JR::caught($jxN70373);
            if (($jcN70373 instanceof \java\lang\Exception)) {
                $e = $jcN70373;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN70373;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function toXmlNode_1($document) {
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\visual\transform\template\customizer\bodies\BodyData::getInstance_0()->NAME, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        return $node;
    }
    public function jinit_GenericCssStyleValidation_1($a1) {
        if (\JR::isA($a1, 'Document')) {
            return $this->jinit_GenericCssStyleValidation_1_Document($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_GenericCssStyleValidation_1_HashMap($a1);
        }
        return $this->jinit_GenericCssStyleValidation_1_Document($a1);
    }
}

\org\allbinary\logic\visual\transform\template\customizer\includes\style\css\GenericCssStyleValidation::jclinit();

