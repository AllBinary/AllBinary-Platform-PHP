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
        $scaledImages = \JR::newArray(\count($images), null);
        $index = \count($images);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $scaledImages[$index] = $this->scale_3($images[$index], $width, $height);
        }
        return $scaledImages;
    }
    public function scale_3($image, $width, $height) {
        $scaledImage = \org\allbinary\media\image\ImageCopyUtil::getInstance_0()->createImageWH_4($image, $width, $height, true);
        return $scaledImage;
    }
}

\org\allbinary\media\image\ImageJ2MEScaleUtil::jclinit();

