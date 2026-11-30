<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\linux;

class Unknown extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\components\interfaces\HardwareComponentInterface {
    public $data = null;
    public static $jci_Unknown = false;

    public static function jclinit() {
        if (self::$jci_Unknown) {
            return;
        }
        self::$jci_Unknown = true;
    }

    public function initFields_Unknown() {
        return $this;
    }
    public function jinit_Unknown_1($data) {
        $this->jinit_Object_0();
        $this->initFields_Unknown();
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

\org\allbinary\logic\system\hardware\components\linux\Unknown::jclinit();

