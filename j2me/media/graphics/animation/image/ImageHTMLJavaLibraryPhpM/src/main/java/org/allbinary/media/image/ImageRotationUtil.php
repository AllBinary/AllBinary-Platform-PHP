<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageRotationUtil extends \java\lang\Object_ {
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
    public function createRotatedImage_2($originalImage, $rotationInDegrees) {
        $image = \org\allbinary\media\image\ImageCreationUtil::getInstance_0()->getInstance_2($originalImage->getWidth_0(), $originalImage->getHeight_0());
        if ($image->isMutable_0()) {
            $originalPlayNImage = null;
            if ($originalImage->isMutable_0()) {
                $originalHTMLImage = $originalImage;
                $originalPlayNImage = $originalHTMLImage->getImage_0();
            } else {
                $originalHTMLImage = $originalImage;
                $originalPlayNImage = $originalHTMLImage->getImage_0();
            }
            $htmlImage = $image;
            $canvasImage = $htmlImage->getImage_0();
            $canvasSurface = $htmlImage->getCanvasSurface_1($canvasImage);
            $canvasSurface->translate_2(\JR::div($originalPlayNImage->width_0(), 2), \JR::div($originalPlayNImage->height_0(), 2));
            $canvasSurface->rotate_1(\JR::f32(\java\lang\Math::toRadians_1($rotationInDegrees)));
            $canvasSurface->drawImage_3($originalPlayNImage, \JR::div((-$originalPlayNImage->width_0()), 2), \JR::div((-$originalPlayNImage->height_0()), 2));
            return $image;
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not Mutable'));
        }
    }
}

\org\allbinary\media\image\ImageRotationUtil::jclinit();

