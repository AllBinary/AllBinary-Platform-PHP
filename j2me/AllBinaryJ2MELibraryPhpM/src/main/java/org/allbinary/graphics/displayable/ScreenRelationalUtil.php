<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable;

class ScreenRelationalUtil extends \java\lang\Object_ {
    public static $jci_ScreenRelationalUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ScreenRelationalUtil) {
            return;
        }
        self::$jci_ScreenRelationalUtil = true;
        self::$instance = (new \org\allbinary\graphics\displayable\ScreenRelationalUtil())->jinit_ScreenRelationalUtil_0();
    }

    public function initFields_ScreenRelationalUtil() {
        return $this;
    }

    public function jinit_ScreenRelationalUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ScreenRelationalUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getScaleImage_1($image) {
        return $this->getScaleWH_2($image->getWidth_0(), $image->getHeight_0());
    }
    public function getScaleWH_2($aWidth, $aHeight) {
        return $this->getScaleWHA_3($aWidth, $aHeight, 20);
    }
    public function getScaleWHA_3($aWidth, $aHeight, $add) {
        $displayInfoSingleton = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $last = $displayInfoSingleton->getLast_0();
        $width = \JR::f32($last[$displayInfoSingleton->WIDTH]);
        $height = \JR::f32($last[$displayInfoSingleton->HEIGHT]);
        $largestSize = $width;
        if (($largestSize < $height)) {
            $largestSize = $height;
        }
        $scale = \JR::f32(\JR::ddiv(($largestSize), \JR::f32($aWidth)));
        return $scale;
    }
    public function getScaledHeight_2($aWidth, $aHeight) {
        return \JR::d2i((\JR::f32($this->getScaleWH_2($aWidth, $aHeight) * \JR::f32($aHeight))));
    }
    public function getScaledHeightAdd_3($aWidth, $aHeight, $add) {
        return \JR::d2i((\JR::f32($this->getScaleWHA_3($aWidth, $aHeight, $add) * \JR::f32($aHeight))));
    }
}

\org\allbinary\graphics\displayable\ScreenRelationalUtil::jclinit();

