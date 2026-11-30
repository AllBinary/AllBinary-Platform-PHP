<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageToRotationImageArrayUtil extends \java\lang\Object_ {
    public static $jci_ImageToRotationImageArrayUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageToRotationImageArrayUtil) {
            return;
        }
        self::$jci_ImageToRotationImageArrayUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageToRotationImageArrayUtil())->jinit_ImageToRotationImageArrayUtil_0();
    }

    public function initFields_ImageToRotationImageArrayUtil() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageToRotationImageArrayUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageToRotationImageArrayUtil();
        return $this;
    }
    public function generate_3($image, $angleIncrement, $totalAngle) {
        $imageRotationUtil = \org\allbinary\media\image\ImageRotationUtil::getInstance_0();
        $totalFrames = \JR::idiv($totalAngle, $angleIncrement);
        $imageArray = \JR::newArray($totalFrames, null);
        $imageArray[0] = $image;
        $index = 1;
        for (; ($index < $totalFrames); $index = \JR::i32($index + 1)) {
            $imageArray[$index] = $imageRotationUtil->createRotatedImage_2($image, \JR::i32($index * $angleIncrement));
        }
        return $imageArray;
    }
}

\org\allbinary\media\image\ImageToRotationImageArrayUtil::jclinit();

