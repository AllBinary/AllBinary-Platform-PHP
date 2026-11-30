<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageModifierUtil extends \java\lang\Object_ {
    public $paint = null;
    public static $jci_ImageModifierUtil = false;

    public static function jclinit() {
        if (self::$jci_ImageModifierUtil) {
            return;
        }
        self::$jci_ImageModifierUtil = true;
    }

    public function initFields_ImageModifierUtil() {
        $this->paint = (new \android\graphics\Paint())->jinit_Paint_1(\android\graphics\Paint::$ANTI_ALIAS_FLAG);
        return $this;
    }

    public function jinit_ImageModifierUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageModifierUtil();
        return $this;
    }
    public static function getInstanceOrCreate_0() {
        return (new \org\allbinary\media\image\ImageModifierUtil())->jinit_ImageModifierUtil_0();
    }
    public function setColor_4($unusedOriginalImage, $image, $imageIndex, $basicColor) {
        $this->paint->setColorFilter_1((new \android\graphics\PorterDuffColorFilter())->jinit_PorterDuffColorFilter_2($basicColor->intValue_0(), \android\graphics\PorterDuff::$Mode->SRC_IN));
    }
    public function changeColor_4($unusedOriginalImage, $image, $imageIndex, $basicColor) {
        $this->paint->setColorFilter_1((new \android\graphics\PorterDuffColorFilter())->jinit_PorterDuffColorFilter_2($basicColor->intValue_0(), \android\graphics\PorterDuff::$Mode->SRC_IN));
    }
    public function setAlpha_4($originalImage, $image, $imageIndex, $alphaInt) {
        if (($alphaInt != $this->paint->getAlpha_0())) {
            $this->paint->setAlpha_1($alphaInt);
        }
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

