<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template\customizer\includes\globals;

class GlobalsValidation extends \org\allbinary\logic\control\validate\Validation implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $storeFrontInterface = null;
    public static $jci_GlobalsValidation = false;

    public static function jclinit() {
        if (self::$jci_GlobalsValidation) {
            return;
        }
        self::$jci_GlobalsValidation = true;
    }

    public function initFields_GlobalsValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GlobalsValidation_1_String($storeName) {
        $this->jinit_Validation_0();
        $this->initFields_GlobalsValidation();
        $this->storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($storeName);
        return $this;
    }
    public function jinit_GlobalsValidation_1_Document($document) {
        $this->jinit_Validation_0();
        $this->initFields_GlobalsValidation();
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(\org\allbinary\string\CommonStrings::getInstance_0()->NOT_IMPLEMENTED));
        return $this;
    }
    public function isValid_0() {
        try {
            $valid = true;
            return $valid;
        } catch (\Throwable $jxN71839) {
            $jcN71839 = \JR::caught($jxN71839);
            if (($jcN71839 instanceof \java\lang\Exception)) {
                $e = $jcN71839;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN71839;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN72117) {
            $jcN72117 = \JR::caught($jxN72117);
            if (($jcN72117 instanceof \java\lang\Exception)) {
                $e = $jcN72117;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN72117;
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
        $node = $document->createElement_1(\org\allbinary\logic\visual\transform\template\customizer\includes\globals\GlobalsData::$NAME);
        $node->appendChild_1((new \org\allbinary\business\context\modules\storefront\StoreFrontView())->jinit_StoreFrontView_1($this->storeFrontInterface)->toXmlNode_1($document));
        return $node;
    }
    public function jinit_GlobalsValidation_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->jinit_GlobalsValidation_1_String($a1);
        }
        if (\JR::isA($a1, 'Document')) {
            return $this->jinit_GlobalsValidation_1_Document($a1);
        }
        return $this->jinit_GlobalsValidation_1_String($a1);
    }
}

\org\allbinary\logic\visual\transform\template\customizer\includes\globals\GlobalsValidation::jclinit();

