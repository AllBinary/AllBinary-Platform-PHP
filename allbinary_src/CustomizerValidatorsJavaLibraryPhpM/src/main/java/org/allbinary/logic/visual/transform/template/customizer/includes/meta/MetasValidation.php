<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template\customizer\includes\meta;

class MetasValidation extends \org\allbinary\logic\control\validate\Validation implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $storeFrontInterface = null;
    public $metaValidationVector = null;
    public static $jci_MetasValidation = false;

    public static function jclinit() {
        if (self::$jci_MetasValidation) {
            return;
        }
        self::$jci_MetasValidation = true;
    }

    public function initFields_MetasValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_MetasValidation_1_String($storeName) {
        $this->jinit_Validation_0();
        $this->initFields_MetasValidation();
        $this->storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($storeName);
        $this->metaValidationVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $contentValue = (\JR::s($this->storeFrontInterface->getName_0()) . ' E-Commerce Site');
        $keywordsMetaValidation = (new \org\allbinary\logic\visual\transform\template\customizer\includes\meta\MetaValidation())->jinit_MetaValidation_4(\org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeDataFactory::getInstance_0()->NAME, 'Keywords', \org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeValuesData::getInstance_0()->KEYWORDS, $contentValue);
        $abstractMetaValidation = (new \org\allbinary\logic\visual\transform\template\customizer\includes\meta\MetaValidation())->jinit_MetaValidation_4(\org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeDataFactory::getInstance_0()->NAME, 'Abstract', \org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeValuesData::getInstance_0()->ABSTRACT, $contentValue);
        $descriptionMetaValidation = (new \org\allbinary\logic\visual\transform\template\customizer\includes\meta\MetaValidation())->jinit_MetaValidation_4(\org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeDataFactory::getInstance_0()->NAME, 'Description', \org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeValuesData::getInstance_0()->DESCRIPTION, $contentValue);
        $this->metaValidationVector->add_1($keywordsMetaValidation);
        $this->metaValidationVector->add_1($abstractMetaValidation);
        $this->metaValidationVector->add_1($descriptionMetaValidation);
        return $this;
    }
    public function jinit_MetasValidation_1_Document($document) {
        $this->jinit_Validation_0();
        $this->initFields_MetasValidation();
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(\org\allbinary\string\CommonStrings::getInstance_0()->NOT_IMPLEMENTED));
        return $this;
    }
    public function isValid_0() {
        try {
            $valid = true;
            return $valid;
        } catch (\Throwable $jxN72449) {
            $jcN72449 = \JR::caught($jxN72449);
            if (($jcN72449 instanceof \java\lang\Exception)) {
                $e = $jcN72449;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN72449;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN72727) {
            $jcN72727 = \JR::caught($jxN72727);
            if (($jcN72727 instanceof \java\lang\Exception)) {
                $e = $jcN72727;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN72727;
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
        $node = $document->createElement_1(\org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetasData::getInstance_0()->NAME);
        $metaArray = $this->metaValidationVector->toArrayType_1(\JR::newArray($this->metaValidationVector->size_0(), null));
        $size = \count($metaArray);
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $metaValidation = $metaArray[$i];
            $node->appendChild_1($metaValidation->toXmlNode_1($document));
        }
        return $node;
    }
    public function jinit_MetasValidation_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->jinit_MetasValidation_1_String($a1);
        }
        if (\JR::isA($a1, 'Document')) {
            return $this->jinit_MetasValidation_1_Document($a1);
        }
        return $this->jinit_MetasValidation_1_String($a1);
    }
}

\org\allbinary\logic\visual\transform\template\customizer\includes\meta\MetasValidation::jclinit();

