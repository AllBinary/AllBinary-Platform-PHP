<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class BasicColorUtil extends \java\lang\Object_ {
    public $ZERO_ARRAY = null;
    public $ALPHA = 0;
    public $isAlpha = false;
    public $ffOpaque = false;
    public static $jci_BasicColorUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicColorUtil) {
            return;
        }
        self::$jci_BasicColorUtil = true;
        self::$instance = (new \org\allbinary\graphics\color\BasicColorUtil())->jinit_BasicColorUtil_0();
    }

    public function initFields_BasicColorUtil() {
        $this->ZERO_ARRAY = \JR::newArray(0, null);
        $this->ALPHA = \JR::i32(0xFF000000);
        $this->isAlpha = true;
        $this->ffOpaque = true;
        return $this;
    }

    public function jinit_BasicColorUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicColorUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getRGB_3($red, $green, $blue) {
        $value = 0;
        if ($this->isAlpha) {
            if ($this->ffOpaque) {
                $value = $this->ALPHA;
            }
        }
        $value = ((\JR::shl($red, 16)) | $value);
        $value = ((\JR::shl($green, 8)) | $value);
        $value = ($blue | $value);
        return $value;
    }
    public function getARGB_4($alphaValue, $r, $g, $b) {
        return \JR::i32(\JR::i32(\JR::i32((((\JR::shl($alphaValue, 24)) & $this->ALPHA)) + (((\JR::shl($r, 16)) & 0x00FF0000))) + (((\JR::shl($g, 8)) & 0x0000FF00))) + (($b & 0x000000FF)));
    }
    public function get_2($alphaValue, $color) {
        return \JR::i32((((\JR::shl($alphaValue, 24)) & $this->ALPHA)) + $color);
    }
    public function invert_1($color) {
        return ((\JR::i32(0xFFFFFF - $color)) | $this->ALPHA);
    }
}

\org\allbinary\graphics\color\BasicColorUtil::jclinit();

