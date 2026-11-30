<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components;

class Component extends \java\lang\Object_ {
    public $name = null;
    public static $jci_Component = false;

    public static function jclinit() {
        if (self::$jci_Component) {
            return;
        }
        self::$jci_Component = true;
    }

    public function initFields_Component() {
        return $this;
    }
    public function jinit_Component_1($componentName) {
        $this->jinit_Object_0();
        $this->initFields_Component();
        $this->name = $componentName;
        return $this;
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\logic\system\hardware\components\Component::jclinit();

