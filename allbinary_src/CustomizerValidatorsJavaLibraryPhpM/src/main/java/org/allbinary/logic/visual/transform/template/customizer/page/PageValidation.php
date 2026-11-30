<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template\customizer\page;

class PageValidation extends \org\allbinary\logic\control\validate\Validation implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $title = null;
    public static $jci_PageValidation = false;

    public static function jclinit() {
        if (self::$jci_PageValidation) {
            return;
        }
        self::$jci_PageValidation = true;
    }

    public function initFields_PageValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PageValidation_0() {
        $this->jinit_Validation_0();
        $this->initFields_PageValidation();
        $this->title = (new \org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleValidation())->jinit_TitleValidation_0();
        return $this;
    }
    public function jinit_PageValidation_1_Document($document) {
        $this->jinit_Validation_0();
        $this->initFields_PageValidation();
        $node = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleData::getInstance_0()->NAME, $document->getElementsByTagName_1(\org\allbinary\business\page\PageData::getInstance_0()->NAME));
        $this->title = (new \org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleValidation())->jinit_TitleValidation_1($node);
        return $this;
    }
    public function jinit_PageValidation_1_HashMap($hashMap) {
        $this->jinit_Validation_0();
        $this->initFields_PageValidation();
        $this->getFormData_1($hashMap);
        return $this;
    }
    public function getFormData_1($hashMap) {
        $this->title = (new \org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleValidation())->jinit_TitleValidation_1($hashMap);
    }
    public function isValid_0() {
        try {
            $valid = true;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('PageValidation', $this, $this->commonStrings->IS_VALID);
            }
            if ((!\JV::booleanValue_0($this->title->isValid_0()))) {
                $valid = false;
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('PageValidation: ' . \JR::str($valid)), $this, $this->commonStrings->IS_VALID);
            }
            return $valid;
        } catch (\Throwable $jxN69994) {
            $jcN69994 = \JR::caught($jxN69994);
            if (($jcN69994 instanceof \java\lang\Exception)) {
                $e = $jcN69994;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN69994;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ((!\JV::booleanValue_0($this->title->isValid_0()))) {
                $stringBuffer->append_1($this->title->validationInfo_0());
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN70581) {
            $jcN70581 = \JR::caught($jxN70581);
            if (($jcN70581 instanceof \java\lang\Exception)) {
                $e = $jcN70581;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN70581;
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
        $node = $document->createElement_1(\org\allbinary\business\page\PageData::getInstance_0()->NAME);
        $node->appendChild_1($this->title->toXmlNode_1($document));
        return $node;
    }
    public function jinit_PageValidation_1($a1) {
        if (\JR::isA($a1, 'Document')) {
            return $this->jinit_PageValidation_1_Document($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_PageValidation_1_HashMap($a1);
        }
        return $this->jinit_PageValidation_1_Document($a1);
    }
}

\org\allbinary\logic\visual\transform\template\customizer\page\PageValidation::jclinit();

