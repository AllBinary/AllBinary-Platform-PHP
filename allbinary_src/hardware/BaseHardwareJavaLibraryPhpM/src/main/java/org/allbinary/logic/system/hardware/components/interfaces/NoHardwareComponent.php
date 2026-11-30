<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\interfaces;

class NoHardwareComponent extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\components\interfaces\HardwareComponentInterface {
    public static $jci_NoHardwareComponent = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NoHardwareComponent) {
            return;
        }
        self::$jci_NoHardwareComponent = true;
        self::$instance = (new \org\allbinary\logic\system\hardware\components\interfaces\NoHardwareComponent())->jinit_NoHardwareComponent_0();
    }

    public function initFields_NoHardwareComponent() {
        return $this;
    }

    public function jinit_NoHardwareComponent_0() {
        $this->jinit_Object_0();
        $this->initFields_NoHardwareComponent();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function compareTo_1($componentInterface) {
        if ((\JR::same($this, $componentInterface))) {
            return true;
        }
        return false;
    }
    public function toString_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->NULL_STRING;
    }
}

\org\allbinary\logic\system\hardware\components\interfaces\NoHardwareComponent::jclinit();

