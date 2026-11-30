<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchScreenTypesFactory extends \java\lang\Object_ {
    public $FINGER = null;
    public $NOTOUCH = null;
    public $STYLUS = null;
    public $UNDEFINED = null;
    public static $jci_TouchScreenTypesFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TouchScreenTypesFactory) {
            return;
        }
        self::$jci_TouchScreenTypesFactory = true;
        self::$instance = (new \org\allbinary\input\motion\button\TouchScreenTypesFactory())->jinit_TouchScreenTypesFactory_0();
    }

    public function initFields_TouchScreenTypesFactory() {
        $this->FINGER = (new \org\allbinary\input\motion\button\TouchScreenType())->jinit_TouchScreenType_1('Finger');
        $this->NOTOUCH = (new \org\allbinary\input\motion\button\TouchScreenType())->jinit_TouchScreenType_1('No Touch');
        $this->STYLUS = (new \org\allbinary\input\motion\button\TouchScreenType())->jinit_TouchScreenType_1('Stylus');
        $this->UNDEFINED = (new \org\allbinary\input\motion\button\TouchScreenType())->jinit_TouchScreenType_1('Undefined');
        return $this;
    }

    public function jinit_TouchScreenTypesFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TouchScreenTypesFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\input\motion\button\TouchScreenTypesFactory::jclinit();

