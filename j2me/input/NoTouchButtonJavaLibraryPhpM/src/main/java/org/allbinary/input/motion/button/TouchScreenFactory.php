<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchScreenFactory extends \java\lang\Object_ {
    public $multiTouch = false;
    public $touch = false;
    public $touchScreenType = null;
    public static $jci_TouchScreenFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_TouchScreenFactory) {
            return;
        }
        self::$jci_TouchScreenFactory = true;
        self::$SINGLETON = (new \org\allbinary\input\motion\button\TouchScreenFactory())->jinit_TouchScreenFactory_0();
    }

    public function initFields_TouchScreenFactory() {
        $this->touchScreenType = \org\allbinary\input\motion\button\TouchScreenTypesFactory::getInstance_0()->NOTOUCH;
        return $this;
    }
    public function jinit_TouchScreenFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TouchScreenFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function isMultiTouch_0() {
        return $this->multiTouch;
    }
    public function setTouch_1($touch) {
    }
    public function isTouch_0() {
        return $this->touch;
    }
    public function getTouchScreenType_0() {
        return $this->touchScreenType;
    }
}

\org\allbinary\input\motion\button\TouchScreenFactory::jclinit();

