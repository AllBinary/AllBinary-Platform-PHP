<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template\customizer\includes\meta;

class MetaValidation extends \org\allbinary\logic\control\validate\Validation implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $label = null;
    public $name = null;
    public $httpEquiv = null;
    public $content = null;
    public static $jci_MetaValidation = false;

    public static function jclinit() {
        if (self::$jci_MetaValidation) {
            return;
        }
        self::$jci_MetaValidation = true;
    }

    public function initFields_MetaValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_MetaValidation_4($htmlMetaAttributeData, $label, $attributeValue, $contentValue) {
        $this->jinit_Validation_0();
        $this->initFields_MetaValidation();
        $this->label = $label;
        if ($htmlMetaAttributeData->equals_1(\org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeDataFactory::getInstance_0()->HTTP_EQUIV)) {
            $this->httpEquiv = $attributeValue;
        } else if ($htmlMetaAttributeData->equals_1(\org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeDataFactory::getInstance_0()->NAME)) {
            $this->name = $attributeValue;
        }
        $this->content = $contentValue;
        return $this;
    }
    public function jinit_MetaValidation_1($document) {
        $this->jinit_Validation_0();
        $this->initFields_MetaValidation();
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(\org\allbinary\string\CommonStrings::getInstance_0()->NOT_IMPLEMENTED));
        return $this;
    }
    public function isValid_0() {
        try {
            $valid = true;
            return $valid;
        } catch (\Throwable $jxN70895) {
            $jcN70895 = \JR::caught($jxN70895);
            if (($jcN70895 instanceof \java\lang\Exception)) {
                $e = $jcN70895;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70895;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN71173) {
            $jcN71173 = \JR::caught($jxN71173);
            if (($jcN71173 instanceof \java\lang\Exception)) {
                $e = $jcN71173;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN71173;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $htmlMetaAttributeDataFactory = \org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeDataFactory::getInstance_0();
        $hashMap->put_2(\JS::toString_0(\org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaData::getInstance_0()->LABEL), $this->label);
        $hashMap->put_2(\JV::toString_0($htmlMetaAttributeDataFactory->NAME), $this->name);
        $hashMap->put_2(\JV::toString_0($htmlMetaAttributeDataFactory->HTTP_EQUIV), $this->httpEquiv);
        $hashMap->put_2(\JV::toString_0($htmlMetaAttributeDataFactory->CONTENT), $this->content);
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \JV::toString_0(\org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaData::getInstance_0()->NAME), $this->toHashMap_0());
        return $node;
    }
}

\org\allbinary\logic\visual\transform\template\customizer\includes\meta\MetaValidation::jclinit();

