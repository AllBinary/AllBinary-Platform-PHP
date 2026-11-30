<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware;

class NoHardware extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\HardwareInterface {
    public static $jci_NoHardware = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NoHardware) {
            return;
        }
        self::$jci_NoHardware = true;
        self::$instance = (new \org\allbinary\logic\system\hardware\NoHardware())->jinit_NoHardware_0();
    }

    public function initFields_NoHardware() {
        return $this;
    }

    public function jinit_NoHardware_0() {
        $this->jinit_Object_0();
        $this->initFields_NoHardware();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getComponent_1($index) {
        return \org\allbinary\logic\system\hardware\components\interfaces\NoHardwareComponent::getInstance_0();
    }
    public function toString_0() {
        return 'No Hardware';
    }
    public function compareTo_1($hardwareInterface) {
        return true;
    }
    public function difference_1($hardwareInterface) {
        return \org\allbinary\logic\StdUtil::getInstance_0()->NULL_TABLE;
    }
}

\org\allbinary\logic\system\hardware\NoHardware::jclinit();

