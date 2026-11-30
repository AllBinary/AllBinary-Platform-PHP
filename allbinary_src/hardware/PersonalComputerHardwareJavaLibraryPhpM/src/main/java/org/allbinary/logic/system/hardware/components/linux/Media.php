<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\linux;

class Media extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\components\interfaces\HardwareComponentInterface, \org\allbinary\logic\system\hardware\components\interfaces\MediaInterface {
    public $data = null;
    public static $jci_Media = false;

    public static function jclinit() {
        if (self::$jci_Media) {
            return;
        }
        self::$jci_Media = true;
    }

    public function initFields_Media() {
        return $this;
    }
    public function jinit_Media_1($data) {
        $this->jinit_Object_0();
        $this->initFields_Media();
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

\org\allbinary\logic\system\hardware\components\linux\Media::jclinit();

