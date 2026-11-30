<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\validate;

class Validation extends \java\lang\Object_ implements \org\allbinary\logic\control\validate\ValidationInterface {
    public $commonStrings = null;
    public static $jci_Validation = false;

    public static function jclinit() {
        if (self::$jci_Validation) {
            return;
        }
        self::$jci_Validation = true;
    }

    public function initFields_Validation() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_Validation_0() {
        $this->jinit_Object_0();
        $this->initFields_Validation();
        return $this;
    }
    public function isValid_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function toValidationInfoNode_1($document) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function toValidationInfoDoc_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function validationInfo_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\logic\control\validate\Validation::jclinit();

