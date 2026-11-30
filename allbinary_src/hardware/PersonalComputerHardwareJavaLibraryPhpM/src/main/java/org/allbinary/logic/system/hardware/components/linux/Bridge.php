<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\linux;

class Bridge extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\components\interfaces\HardwareComponentInterface, \org\allbinary\logic\system\hardware\components\interfaces\BridgeInterface {
    public $data = null;
    public static $jci_Bridge = false;

    public static function jclinit() {
        if (self::$jci_Bridge) {
            return;
        }
        self::$jci_Bridge = true;
    }

    public function initFields_Bridge() {
        return $this;
    }
    public function jinit_Bridge_1($data) {
        $this->jinit_Object_0();
        $this->initFields_Bridge();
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

\org\allbinary\logic\system\hardware\components\linux\Bridge::jclinit();

