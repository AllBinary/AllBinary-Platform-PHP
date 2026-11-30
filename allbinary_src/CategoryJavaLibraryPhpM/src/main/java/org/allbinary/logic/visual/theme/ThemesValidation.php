<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\theme;

class ThemesValidation extends \org\allbinary\logic\control\validate\Validation implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $themeVector = null;
    public static $jci_ThemesValidation = false;

    public static function jclinit() {
        if (self::$jci_ThemesValidation) {
            return;
        }
        self::$jci_ThemesValidation = true;
    }

    public function initFields_ThemesValidation() {
        return $this;
    }
    public function jinit_ThemesValidation_0() {
        $this->jinit_Validation_0();
        $this->initFields_ThemesValidation();
        $this->themeVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_ThemesValidation_1_Node($node) {
        $this->jinit_Validation_0();
        $this->initFields_ThemesValidation();
        return $this;
    }
    public function jinit_ThemesValidation_1_HashMap($hashMap) {
        $this->jinit_Validation_0();
        $this->initFields_ThemesValidation();
        return $this;
    }
    public function isValid_0() {
        return true;
    }
    public function validationInfo_0() {
        return null;
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function toXmlNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\logic\visual\theme\ThemesData::getInstance_0()->NAME);
        $size = $this->themeVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $themeDomNodeInterface = $this->themeVector->get_1($i);
            $node->appendChild_1($themeDomNodeInterface->toXmlNode_1($document));
        }
        return $node;
    }
    public function jinit_ThemesValidation_1($a1) {
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_ThemesValidation_1_Node($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_ThemesValidation_1_HashMap($a1);
        }
        return $this->jinit_ThemesValidation_1_Node($a1);
    }
}

\org\allbinary\logic\visual\theme\ThemesValidation::jclinit();

