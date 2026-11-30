<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\linux;

class Usb extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\components\interfaces\HardwareComponentInterface, \org\allbinary\logic\system\hardware\components\interfaces\UsbInterface {
    public $data = null;
    public static $jci_Usb = false;

    public static function jclinit() {
        if (self::$jci_Usb) {
            return;
        }
        self::$jci_Usb = true;
    }

    public function initFields_Usb() {
        return $this;
    }
    public function jinit_Usb_1($data) {
        $this->jinit_Object_0();
        $this->initFields_Usb();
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

\org\allbinary\logic\system\hardware\components\linux\Usb::jclinit();

