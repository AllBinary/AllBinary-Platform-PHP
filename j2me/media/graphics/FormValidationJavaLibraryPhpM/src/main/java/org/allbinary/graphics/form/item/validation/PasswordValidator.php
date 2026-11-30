<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form\item\validation;

class PasswordValidator extends \org\allbinary\graphics\form\item\validation\TextFieldItemValidator {
    public static $jci_PasswordValidator = false;

    public static function jclinit() {
        if (self::$jci_PasswordValidator) {
            return;
        }
        self::$jci_PasswordValidator = true;
    }

    public function initFields_PasswordValidator() {
        return $this;
    }
    public function jinit_PasswordValidator_4($textFieldItem, $min, $max, $allowOnEmpty) {
        $this->jinit_TextFieldItemValidator_4($textFieldItem, $min, $max, $allowOnEmpty);
        $this->initFields_PasswordValidator();
        return $this;
    }
}

\org\allbinary\graphics\form\item\validation\PasswordValidator::jclinit();

