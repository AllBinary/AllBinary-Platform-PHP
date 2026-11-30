<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageJ2MEScaleUtil extends \java\lang\Object_ {
    public static $jci_ImageJ2MEScaleUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageJ2MEScaleUtil) {
            return;
        }
        self::$jci_ImageJ2MEScaleUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageJ2MEScaleUtil())->jinit_ImageJ2MEScaleUtil_0();
    }

    public function initFields_ImageJ2MEScaleUtil() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageJ2MEScaleUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageJ2MEScaleUtil();
        return $this;
    }
    public function scaleArray_3($images, $width, $height) {
        $index = 0;
        for (; ($index < \count($images)); $index = \JR::i32($index + 1)) {
            $image = $images[$index];
            $images[$index] = \org\allbinary\media\image\ImageScaleUtil::getInstance_0()->createImage2_7(\org\allbinary\image\GameFeatureImageCacheFactory::getInstance_0(), $image, \JR::f32(\JR::ddiv(\JR::f32($width), 2.0)), \JR::f32($image->getWidth_0()), \JR::f32($height), \JR::f32($image->getHeight_0()), false);
        }
        return $images;
    }
    public function scale_3($image, $width, $height) {
        return \org\allbinary\media\image\ImageScaleUtil::getInstance_0()->createImage2_7(\org\allbinary\image\GameFeatureImageCacheFactory::getInstance_0(), $image, \JR::f32($width), \JR::f32($image->getWidth_0()), \JR::f32($height), \JR::f32($image->getHeight_0()), false);
    }
}

\org\allbinary\media\image\ImageJ2MEScaleUtil::jclinit();

