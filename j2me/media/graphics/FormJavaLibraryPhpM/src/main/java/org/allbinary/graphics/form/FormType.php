<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form;

class FormType extends \java\lang\Object_ {
    public $name = null;
    public static $jci_FormType = false;

    public static function jclinit() {
        if (self::$jci_FormType) {
            return;
        }
        self::$jci_FormType = true;
    }

    public function initFields_FormType() {
        return $this;
    }
    public function jinit_FormType_1($name) {
        $this->jinit_Object_0();
        $this->initFields_FormType();
        $this->name = $name;
        return $this;
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\graphics\form\FormType::jclinit();

