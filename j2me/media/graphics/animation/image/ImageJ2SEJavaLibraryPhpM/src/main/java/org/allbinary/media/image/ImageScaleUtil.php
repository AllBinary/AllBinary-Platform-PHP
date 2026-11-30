<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageScaleUtil extends \java\lang\Object_ {
    public $imageUtil = null;
    public $imageJ2SEUtil = null;
    public $imageCreationUtil = null;
    public static $jci_ImageScaleUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageScaleUtil) {
            return;
        }
        self::$jci_ImageScaleUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageScaleUtil())->jinit_ImageScaleUtil_0();
    }

    public function initFields_ImageScaleUtil() {
        $this->imageUtil = \org\allbinary\media\image\ImageUtil::getInstance_0();
        $this->imageJ2SEUtil = \org\allbinary\media\image\ImageJ2SEUtil::getInstance_0();
        $this->imageCreationUtil = \org\allbinary\media\image\ImageCreationUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageScaleUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageScaleUtil();
        return $this;
    }
    public function createImage2_7($imageCache, $originalImage, $scaleNominatorX, $scaleDenominatorX, $scaleNominatorY, $scaleDenominatorY, $cached) {
        return $this->createImage3_8($imageCache, $originalImage, $scaleNominatorX, $scaleDenominatorX, $scaleNominatorY, $scaleDenominatorY, $cached, true);
    }
    public function createImage3_8($imageCache, $originalImage, $scaleNominatorX, $scaleDenominatorX, $scaleNominatorY, $scaleDenominatorY, $cached, $mutable) {
        $width = $originalImage->getWidth_0();
        $height = $originalImage->getHeight_0();
        $scaleX = \JR::f32(\JR::ddiv($scaleNominatorX, $scaleDenominatorX));
        $scaleY = \JR::f32(\JR::ddiv($scaleNominatorY, $scaleDenominatorY));
        $image = null;
        if ($cached) {
            $image = $imageCache->get_3(\JR::getClass($this)->getName_0(), \JR::d2i((\JR::f32(\JR::f32($width) * $scaleX))), \JR::d2i((\JR::f32(\JR::f32($height) * $scaleY))));
        } else {
            $image = $imageCache->get_3('createImage', \JR::d2i((\JR::f32(\JR::f32($width) * $scaleX))), \JR::d2i((\JR::f32(\JR::f32($height) * $scaleY))));
        }
        $this->scale_5($originalImage, $image, $scaleX, $scaleY, true);
        return $image;
    }
    public function scale2_8($originalImage, $originalImageArray, $ximageToShowArray, $unused, $scaleX, $scaleY, $maxScaleX, $maxScaleY) {
        if (((\JR::f32($maxScaleX * \JR::f32($originalImage->getWidth_0())) > \JR::f32($originalImageArray[0]->getWidth_0())) || (\JR::f32($maxScaleY * \JR::f32($originalImage->getHeight_0())) > \JR::f32($originalImageArray[0]->getHeight_0())))) {
            $originalImageArray[0] = $this->imageCreationUtil->createImage_4($originalImage->getWidth_0(), $originalImage->getHeight_0(), $maxScaleX, $maxScaleY);
        }
        $this->scale_5($originalImage, $originalImageArray[0], $scaleX, $scaleY, false);
    }
    public function scale_5($originalImage, $newMaxSizeImage, $scaleX, $scaleY, $clear) {
        $bufferedImage = $this->imageUtil->getBufferedImage_1($originalImage);
        $newBufferedImage = $this->imageUtil->getBufferedImage_1($newMaxSizeImage);
        $at = \java\awt\geom\AffineTransform::getScaleInstance_2($scaleX, $scaleY);
        $g = $newBufferedImage->createGraphics_0();
        if ($clear) {
            $g->setBackground_1($this->imageJ2SEUtil->TRANSPARENT_COLOR);
            $g->clearRect_4(0, 0, $newBufferedImage->getWidth_0(), $newBufferedImage->getHeight_0());
        }
        $g->drawRenderedImage_2($bufferedImage, $at);
        $g->dispose_0();
    }
}

\org\allbinary\media\image\ImageScaleUtil::jclinit();

