<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class ColorLevel extends \java\lang\Object_ {
    public static $jci_ColorLevel = false;
    public static $COLOR_MASK = 0x00FFFFFF;
    public static $MIN = 0x44;
    public static $AVG = 0x77;
    public static $LIGHT = 0xAA;
    public static $HIGH = 0xEE;

    public static function jclinit() {
        if (self::$jci_ColorLevel) {
            return;
        }
        self::$jci_ColorLevel = true;
    }

    public function initFields_ColorLevel() {
        return $this;
    }
    public function jinit_ColorLevel_0() {
        $this->jinit_Object_0();
        $this->initFields_ColorLevel();
        return $this;
    }
}

\org\allbinary\graphics\color\ColorLevel::jclinit();

