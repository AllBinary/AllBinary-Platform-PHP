<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchScreenTypeFactory extends \java\lang\Object_ {
    public static $jci_TouchScreenTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchScreenTypeFactory) {
            return;
        }
        self::$jci_TouchScreenTypeFactory = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchScreenTypeFactory())->jinit_TouchScreenTypeFactory_0();
    }

    public function initFields_TouchScreenTypeFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TouchScreenTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TouchScreenTypeFactory();
        $touchScreenFactory = \org\allbinary\input\motion\button\TouchScreenFactory::getInstance_0();
        $touchScreenFactory->setTouch_1(false);
        return $this;
    }
}

\org\allbinary\input\motion\button\TouchScreenTypeFactory::jclinit();

