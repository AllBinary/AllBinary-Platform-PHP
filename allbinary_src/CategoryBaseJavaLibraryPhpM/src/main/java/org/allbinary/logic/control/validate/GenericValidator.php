<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\validate;

class GenericValidator extends \org\allbinary\logic\control\validate\ValidatorBase {
    public static $jci_GenericValidator = false;

    public static function jclinit() {
        if (self::$jci_GenericValidator) {
            return;
        }
        self::$jci_GenericValidator = true;
    }

    public function initFields_GenericValidator() {
        return $this;
    }
    public function jinit_GenericValidator_0() {
        $this->jinit_ValidatorBase_0();
        $this->initFields_GenericValidator();
        return $this;
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
}

\org\allbinary\logic\control\validate\GenericValidator::jclinit();

