<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\css\property;

class CssPropertyValidationFactory extends \java\lang\Object_ {
    public static $jci_CssPropertyValidationFactory = false;

    public static function jclinit() {
        if (self::$jci_CssPropertyValidationFactory) {
            return;
        }
        self::$jci_CssPropertyValidationFactory = true;
    }

    public function initFields_CssPropertyValidationFactory() {
        return $this;
    }
    public function jinit_CssPropertyValidationFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CssPropertyValidationFactory();
        return $this;
    }
    public static function getInstance_1($node) {
        return (new \org\allbinary\logic\visual\dhtml\style\css\property\font\FontFamilyValidation())->jinit_FontFamilyValidation_1($node);
    }
}

\org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyValidationFactory::jclinit();

