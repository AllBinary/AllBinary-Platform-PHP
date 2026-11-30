<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\android;

class UnknownHardware extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\components\interfaces\HardwareComponentInterface {
    public $data = null;
    public static $jci_UnknownHardware = false;

    public static function jclinit() {
        if (self::$jci_UnknownHardware) {
            return;
        }
        self::$jci_UnknownHardware = true;
    }

    public function initFields_UnknownHardware() {
        return $this;
    }
    public function jinit_UnknownHardware_1($data) {
        $this->jinit_Object_0();
        $this->initFields_UnknownHardware();
        $this->data = $data;
        return $this;
    }
    public function compareTo_1($componentInterface) {
        return true;
    }
    public function toString_0() {
        return $this->data;
    }
}

\org\allbinary\logic\system\hardware\components\android\UnknownHardware::jclinit();

