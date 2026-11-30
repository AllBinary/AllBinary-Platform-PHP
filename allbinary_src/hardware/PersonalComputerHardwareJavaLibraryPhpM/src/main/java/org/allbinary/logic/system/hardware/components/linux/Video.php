<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\linux;

class Video extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\components\interfaces\HardwareComponentInterface, \org\allbinary\logic\system\hardware\components\interfaces\VideoInterface {
    public $data = null;
    public static $jci_Video = false;

    public static function jclinit() {
        if (self::$jci_Video) {
            return;
        }
        self::$jci_Video = true;
    }

    public function initFields_Video() {
        return $this;
    }
    public function jinit_Video_1($data) {
        $this->jinit_Object_0();
        $this->initFields_Video();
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

\org\allbinary\logic\system\hardware\components\linux\Video::jclinit();

