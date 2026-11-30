<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageModifierUtil extends \java\lang\Object_ {
    public static $jci_ImageModifierUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageModifierUtil) {
            return;
        }
        self::$jci_ImageModifierUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageModifierUtil())->jinit_ImageModifierUtil_0();
    }

    public function initFields_ImageModifierUtil() {
        return $this;
    }

    public function jinit_ImageModifierUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageModifierUtil();
        return $this;
    }
    public static function getInstanceOrCreate_0() {
        return self::$instance;
    }
    public function setColor_4($unusedOriginalImage, $image, $imageIndex, $basicColor) {
    }
    public function changeColor_4($unusedOriginalImage, $image, $imageIndex, $basicColor) {
    }
    public function setAlpha_4($originalImage, $image, $imageIndex, $alphaInt) {
    }
    public function getImageArray_1($originalImageArray) {
        return $originalImageArray;
    }
    public function handleImage_3($imageArray, $index, $image) {
    }
    public function reset_0() {
    }
}

\org\allbinary\media\image\ImageModifierUtil::jclinit();

