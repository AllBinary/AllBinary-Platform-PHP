<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form\item\validation;

class UsernameValidator extends \org\allbinary\graphics\form\item\validation\TextFieldItemValidator {
    public static $jci_UsernameValidator = false;

    public static function jclinit() {
        if (self::$jci_UsernameValidator) {
            return;
        }
        self::$jci_UsernameValidator = true;
    }

    public function initFields_UsernameValidator() {
        return $this;
    }
    public function jinit_UsernameValidator_4($textFieldItem, $min, $max, $allowOnEmpty) {
        $this->jinit_TextFieldItemValidator_4($textFieldItem, $min, $max, $allowOnEmpty);
        $this->initFields_UsernameValidator();
        return $this;
    }
}

\org\allbinary\graphics\form\item\validation\UsernameValidator::jclinit();

