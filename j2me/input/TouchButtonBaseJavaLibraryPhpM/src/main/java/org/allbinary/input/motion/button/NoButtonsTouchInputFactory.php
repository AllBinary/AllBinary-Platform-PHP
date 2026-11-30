<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class NoButtonsTouchInputFactory extends \java\lang\Object_ {
    public static $jci_NoButtonsTouchInputFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NoButtonsTouchInputFactory) {
            return;
        }
        self::$jci_NoButtonsTouchInputFactory = true;
        self::$instance = (new \org\allbinary\input\motion\button\BaseTouchInput())->jinit_BaseTouchInput_0();
    }

    public function initFields_NoButtonsTouchInputFactory() {
        return $this;
    }

    public function jinit_NoButtonsTouchInputFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_NoButtonsTouchInputFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\input\motion\button\NoButtonsTouchInputFactory::jclinit();

