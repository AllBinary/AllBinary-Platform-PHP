<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonsBuilderFactory extends \java\lang\Object_ {
    public static $jci_TouchButtonsBuilderFactory = false;
    public static $NO_TOUCH_BUTTON_BUILDER_FACTORY = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonsBuilderFactory) {
            return;
        }
        self::$jci_TouchButtonsBuilderFactory = true;
        self::$NO_TOUCH_BUTTON_BUILDER_FACTORY = (new \org\allbinary\input\motion\button\TouchButtonsBuilderFactory())->jinit_TouchButtonsBuilderFactory_0();
    }

    public function initFields_TouchButtonsBuilderFactory() {
        return $this;
    }

    public function jinit_TouchButtonsBuilderFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TouchButtonsBuilderFactory();
        return $this;
    }
    public function getInstance_0() {
        return \org\allbinary\input\motion\button\NoButtonsTouchInputFactory::getInstance_0();
    }
}

\org\allbinary\input\motion\button\TouchButtonsBuilderFactory::jclinit();

