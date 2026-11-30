<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template\customizer\hedges\heading;

class HeadingValidation extends \org\allbinary\logic\control\validate\Validation implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $title = null;
    public $logo = null;
    public static $jci_HeadingValidation = false;

    public static function jclinit() {
        if (self::$jci_HeadingValidation) {
            return;
        }
        self::$jci_HeadingValidation = true;
    }

    public function initFields_HeadingValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_HeadingValidation_0() {
        $this->jinit_Validation_0();
        $this->initFields_HeadingValidation();
        $this->title = (new \org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleValidation())->jinit_TitleValidation_0();
        $this->logo = (new \org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoValidation())->jinit_LogoValidation_0();
        return $this;
    }
    public function jinit_HeadingValidation_1_Document($document) {
        $this->jinit_Validation_0();
        $this->initFields_HeadingValidation();
        $headingNodeList = $document->getElementsByTagName_1(\org\allbinary\logic\visual\transform\template\customizer\hedges\heading\HeadingData::$NAME);
        $titleNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleData::getInstance_0()->NAME, $headingNodeList->item_1(0)->getChildNodes_0());
        $logoNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoData::getInstance_0()->NAME, $headingNodeList->item_1(0)->getChildNodes_0());
        $this->title = (new \org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleValidation())->jinit_TitleValidation_1($titleNode);
        $this->logo = (new \org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoValidation())->jinit_LogoValidation_1($logoNode);
        return $this;
    }
    public function jinit_HeadingValidation_1_HashMap($hashMap) {
        $this->jinit_Validation_0();
        $this->initFields_HeadingValidation();
        $this->getFormData_1($hashMap);
        return $this;
    }
    public function getFormData_1($hashMap) {
        $this->title = (new \org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleValidation())->jinit_TitleValidation_1($hashMap);
        $this->logo = (new \org\allbinary\logic\visual\transform\template\customizer\widgets\logo\LogoValidation())->jinit_LogoValidation_1($hashMap);
    }
    public function isValid_0() {
        try {
            $valid = true;
            $titleValid = true;
            $logoValid = true;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->IS_VALID);
            }
            if ((!\JV::booleanValue_0($this->title->isValid_0()))) {
                $titleValid = false;
            }
            if ((!\JV::booleanValue_0($this->logo->isValid_0()))) {
                $logoValid = false;
            } else {
                $this->logo->processLogoFile_0();
            }
            if (((!\JN::booleanValue_0($titleValid)) && (!\JN::booleanValue_0($logoValid)))) {
                $valid = false;
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('HeadingValidation: ' . \JR::str($valid)), $this, $this->commonStrings->IS_VALID);
            }
            return $valid;
        } catch (\Throwable $jxN70678) {
            $jcN70678 = \JR::caught($jxN70678);
            if (($jcN70678 instanceof \java\lang\Exception)) {
                $e = $jcN70678;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70678;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $valid = true;
            $titleValid = true;
            $logoValid = true;
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ((!\JV::booleanValue_0($this->title->isValid_0()))) {
                $titleValid = false;
            }
            if ((!\JV::booleanValue_0($this->logo->isValid_0()))) {
                $logoValid = false;
            }
            if (((!\JN::booleanValue_0($titleValid)) && (!\JN::booleanValue_0($logoValid)))) {
                $valid = false;
            }
            if ((!\JN::booleanValue_0($valid))) {
                $stringBuffer->append_1('Include a title and/or logo for the header.');
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN71563) {
            $jcN71563 = \JR::caught($jxN71563);
            if (($jcN71563 instanceof \java\lang\Exception)) {
                $e = $jcN71563;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN71563;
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
        $node = $document->createElement_1(\org\allbinary\logic\visual\transform\template\customizer\hedges\heading\HeadingData::$NAME);
        $node->appendChild_1($this->logo->toXmlNode_1($document));
        $node->appendChild_1($this->title->toXmlNode_1($document));
        return $node;
    }
    public function jinit_HeadingValidation_1($a1) {
        if (\JR::isA($a1, 'Document')) {
            return $this->jinit_HeadingValidation_1_Document($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_HeadingValidation_1_HashMap($a1);
        }
        return $this->jinit_HeadingValidation_1_Document($a1);
    }
}

\org\allbinary\logic\visual\transform\template\customizer\hedges\heading\HeadingValidation::jclinit();

