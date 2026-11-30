<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchScreenType extends \java\lang\Object_ {
    public $name = null;
    public static $jci_TouchScreenType = false;

    public static function jclinit() {
        if (self::$jci_TouchScreenType) {
            return;
        }
        self::$jci_TouchScreenType = true;
    }

    public function initFields_TouchScreenType() {
        return $this;
    }
    public function jinit_TouchScreenType_1($name) {
        $this->jinit_Object_0();
        $this->initFields_TouchScreenType();
        $this->name = $name;
        return $this;
    }
    public function getName_0() {
        return $this->name;
    }
    public function toString_0() {
        return $this->getName_0();
    }
}

\org\allbinary\input\motion\button\TouchScreenType::jclinit();

