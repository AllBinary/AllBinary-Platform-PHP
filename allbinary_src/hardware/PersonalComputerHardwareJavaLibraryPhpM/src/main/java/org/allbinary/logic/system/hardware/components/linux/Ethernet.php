<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\linux;

class Ethernet extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\components\interfaces\HardwareComponentInterface, \org\allbinary\logic\system\hardware\components\interfaces\EthernetInterface {
    public $data = null;
    public static $jci_Ethernet = false;

    public static function jclinit() {
        if (self::$jci_Ethernet) {
            return;
        }
        self::$jci_Ethernet = true;
    }

    public function initFields_Ethernet() {
        return $this;
    }
    public function jinit_Ethernet_1($data) {
        $this->jinit_Object_0();
        $this->initFields_Ethernet();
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

\org\allbinary\logic\system\hardware\components\linux\Ethernet::jclinit();

