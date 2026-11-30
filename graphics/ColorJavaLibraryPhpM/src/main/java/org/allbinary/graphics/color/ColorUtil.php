<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class ColorUtil extends \java\lang\Object_ {
    public static $jci_ColorUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ColorUtil) {
            return;
        }
        self::$jci_ColorUtil = true;
        self::$instance = (new \org\allbinary\graphics\color\ColorUtil())->jinit_ColorUtil_0();
    }

    public function initFields_ColorUtil() {
        return $this;
    }

    public function jinit_ColorUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ColorUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function isGreyishOrWhiteLike_1($color) {
        if ((((\java\lang\Math::abs_1(\JR::i32($color->getRed_0() - $color->getGreen_0())) > 20) || (\java\lang\Math::abs_1(\JR::i32($color->getRed_0() - $color->getBlue_0())) > 20)) || (\java\lang\Math::abs_1(\JR::i32($color->getGreen_0() - $color->getBlue_0())) > 20))) {
            return false;
        }
        return true;
    }
    public function isDark_1($color) {
        if (((($color->getRed_0() < 0x77) && ($color->getRed_0() < 0x77)) && ($color->getRed_0() < 0x77))) {
            return true;
        }
        return false;
    }
}

\org\allbinary\graphics\color\ColorUtil::jclinit();

