<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageCreationUtil extends \java\lang\Object_ {
    public static $jci_ImageCreationUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageCreationUtil) {
            return;
        }
        self::$jci_ImageCreationUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageCreationUtil())->jinit_ImageCreationUtil_0();
    }

    public function initFields_ImageCreationUtil() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageCreationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageCreationUtil();
        return $this;
    }
    public function createImageWH_2($width, $height) {
        $image = \org\allbinary\image\GameFeatureImageCacheFactory::getInstance_0()->get_3(\JR::getClass($this)->getName_0(), $width, $height);
        return $image;
    }
    public function createImage_4($width, $height, $maxScaleX, $maxScaleY) {
        $image = \org\allbinary\image\GameFeatureImageCacheFactory::getInstance_0()->get_3(\JR::getClass($this)->getName_0(), \JR::i32(\JR::d2i((\JR::f32(\JR::f32($width) * $maxScaleX))) + 1), \JR::i32(\JR::d2i((\JR::f32(\JR::f32($height) * $maxScaleY))) + 1));
        return $image;
    }
}

\org\allbinary\media\image\ImageCreationUtil::jclinit();

