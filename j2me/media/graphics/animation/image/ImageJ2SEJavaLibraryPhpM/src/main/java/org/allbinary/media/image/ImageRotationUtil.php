<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageRotationUtil extends \java\lang\Object_ {
    public $imageJ2SERotationUtil = null;
    public static $jci_ImageRotationUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageRotationUtil) {
            return;
        }
        self::$jci_ImageRotationUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageRotationUtil())->jinit_ImageRotationUtil_0();
    }

    public function initFields_ImageRotationUtil() {
        $this->imageJ2SERotationUtil = \org\allbinary\media\image\ImageJ2SERotationUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageRotationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageRotationUtil();
        return $this;
    }
    public function rotateImage_3($originalImage, $image, $totalAngle) {
        if ($image->isMutable_0()) {
            $j2seImage = $image;
            $newBufferedImage = $j2seImage->getImage_0();
            $originalAwtImage = null;
            if ($originalImage->isMutable_0()) {
                $originalJ2SEImage = $originalImage;
                $originalAwtImage = $originalJ2SEImage->getImage_0();
            } else {
                $originalJ2SEImage = $originalImage;
                $originalAwtImage = $originalJ2SEImage->getImage_0();
            }
            $this->imageJ2SERotationUtil->rotateImage_3($originalAwtImage, $newBufferedImage, $totalAngle);
        } else {
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('Not Mutable', $this, 'getRotatedImage', (new \java\lang\Exception())->jinit_Exception_0());
        }
    }
    public function createRotatedImage_2($originalImage, $rotationInDegrees) {
        $image = \org\allbinary\media\image\ImageCreationUtil::getInstance_0()->createImageWH_2($originalImage->getWidth_0(), $originalImage->getHeight_0());
        if ($image->isMutable_0()) {
            $originalAwtImage = null;
            if ($originalImage->isMutable_0()) {
                $originalJ2SEImage = $originalImage;
                $originalAwtImage = $originalJ2SEImage->getImage_0();
            } else {
                $originalJ2SEImage = $originalImage;
                $originalAwtImage = $originalJ2SEImage->getImage_0();
            }
            $j2seImage = $image;
            $newBufferedImage = $j2seImage->getImage_0();
            $bufferedImage = $this->imageJ2SERotationUtil->createRotatedImage_3($originalAwtImage, $newBufferedImage, $rotationInDegrees);
            return $image;
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not Mutable'));
        }
    }
}

\org\allbinary\media\image\ImageRotationUtil::jclinit();

