<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\linux;

class PCI extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\components\interfaces\HardwareComponentInterface, \org\allbinary\logic\system\hardware\components\interfaces\VideoInterface {
    public $data = null;
    public static $jci_PCI = false;

    public static function jclinit() {
        if (self::$jci_PCI) {
            return;
        }
        self::$jci_PCI = true;
    }

    public function initFields_PCI() {
        return $this;
    }
    public function jinit_PCI_1($data) {
        $this->jinit_Object_0();
        $this->initFields_PCI();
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

\org\allbinary\logic\system\hardware\components\linux\PCI::jclinit();

