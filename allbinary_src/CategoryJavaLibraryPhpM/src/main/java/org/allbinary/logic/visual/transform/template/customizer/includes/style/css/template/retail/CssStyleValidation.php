<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template\customizer\includes\style\css\template\retail;

class CssStyleValidation extends \org\allbinary\logic\control\validate\Validation implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $cssStyleElementVector = null;
    public static $jci_CssStyleValidation = false;

    public static function jclinit() {
        if (self::$jci_CssStyleValidation) {
            return;
        }
        self::$jci_CssStyleValidation = true;
    }

    public function initFields_CssStyleValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CssStyleValidation_0() {
        $this->jinit_Validation_0();
        $this->initFields_CssStyleValidation();
        $this->cssStyleElementVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_CssStyleValidation_1_Document($document) {
        $this->jinit_Validation_0();
        $this->initFields_CssStyleValidation();
        $this->cssStyleElementVector = \org\allbinary\logic\visual\dhtml\style\StylesValidationFactory::getInstance_0()->getInstance_1($document);
        return $this;
    }
    public function jinit_CssStyleValidation_1_HashMap($hashMap) {
        $this->jinit_Validation_0();
        $this->initFields_CssStyleValidation();
        $this->cssStyleElementVector = \org\allbinary\logic\visual\dhtml\style\StylesValidationFactory::getInstance_1($hashMap);
        return $this;
    }
    public function isValid_0() {
        try {
            $isValid = true;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->IS_VALID);
            }
            $size = $this->cssStyleElementVector->size_0();
            $i = 0;
            for (; ($i < $size); $i = \JR::i32($i + 1)) {
                $styleValidationInterface = $this->cssStyleElementVector->get_1($i);
                if ((!\JV::booleanValue_0($styleValidationInterface->isValid_0()))) {
                    $isValid = false;
                }
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('End: ' . \JR::str($isValid)), $this, $this->commonStrings->IS_VALID);
            }
            return $isValid;
        } catch (\Throwable $jxN70681) {
            $jcN70681 = \JR::caught($jxN70681);
            if (($jcN70681 instanceof \java\lang\Exception)) {
                $e = $jcN70681;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70681;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN71465) {
            $jcN71465 = \JR::caught($jxN71465);
            if (($jcN71465 instanceof \java\lang\Exception)) {
                $e = $jcN71465;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN71465;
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
        $node = $document->createElement_1(\org\allbinary\logic\visual\dhtml\style\StylesData::getInstance_0()->NAME);
        $styleNode = $document->createElement_1(\org\allbinary\logic\visual\dhtml\style\StyleData::getInstance_0()->NAME);
        $node->appendChild_1($styleNode);
        $size = $this->cssStyleElementVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $styleDomNodeInterface = $this->cssStyleElementVector->get_1($i);
            $styleNode->appendChild_1($styleDomNodeInterface->toXmlNode_1($document));
        }
        return $node;
    }
    public function jinit_CssStyleValidation_1($a1) {
        if (\JR::isA($a1, 'Document')) {
            return $this->jinit_CssStyleValidation_1_Document($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_CssStyleValidation_1_HashMap($a1);
        }
        return $this->jinit_CssStyleValidation_1_Document($a1);
    }
}

\org\allbinary\logic\visual\transform\template\customizer\includes\style\css\template\retail\CssStyleValidation::jclinit();

