<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\linux;

class Monitor extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\components\interfaces\HardwareComponentInterface, \org\allbinary\logic\system\hardware\components\interfaces\MonitorInterface {
    public $data = null;
    public static $jci_Monitor = false;

    public static function jclinit() {
        if (self::$jci_Monitor) {
            return;
        }
        self::$jci_Monitor = true;
    }

    public function initFields_Monitor() {
        return $this;
    }
    public function jinit_Monitor_1($data) {
        $this->jinit_Object_0();
        $this->initFields_Monitor();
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

\org\allbinary\logic\system\hardware\components\linux\Monitor::jclinit();

