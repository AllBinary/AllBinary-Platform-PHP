<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageScaleUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $imageCopyUtil = null;
    public $gameFeatureFactory = null;
    public $features = null;
    public $NO_COPY = null;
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
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->imageCopyUtil = \org\allbinary\media\image\ImageCopyUtil::getInstance_0();
        $this->gameFeatureFactory = \org\allbinary\game\configuration\feature\GameFeatureFactory::getInstance_0();
        $this->features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $this->NO_COPY = 'SWT should not copy images after initial loading as the alpha is not honored';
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
        if ((!$this->features->isFeature_1($this->gameFeatureFactory->POST_IMAGE_LOADING_MODIFICATION))) {
            $this->logUtil->putF_3($this->NO_COPY, $this, $this->commonStrings->CONSTRUCTOR);
            return $originalImage;
        }
        $width = $originalImage->getWidth_0();
        $height = $originalImage->getHeight_0();
        $scaleX = \JR::f32(\JR::ddiv($scaleNominatorX, $scaleDenominatorX));
        $scaleY = \JR::f32(\JR::ddiv($scaleNominatorY, $scaleDenominatorY));
        $scaledImage = $this->imageCopyUtil->createImageWH_4($originalImage, \JR::d2i((\JR::f32($scaleX * \JR::f32($width)))), \JR::d2i((\JR::f32($scaleY * \JR::f32($height)))), $mutable);
        return $scaledImage;
    }
    public function scale2_8($originalImage, $originalImageArray, $ximageToShowArray, $unused, $scaleX, $scaleY, $maxScaleX, $maxScaleY) {
        $this->scale_9($originalImage, $originalImageArray, $ximageToShowArray, $unused, $scaleX, $scaleY, $maxScaleX, $maxScaleY, true);
    }
    public function scale_9($originalImage, $originalImageArray, $ximageToShowArray, $unused, $scaleX, $scaleY, $maxScaleX, $maxScaleY, $mutable) {
        $width = $originalImage->getWidth_0();
        $height = $originalImage->getHeight_0();
        $scaledImage = $this->imageCopyUtil->createImageWH_4($originalImage, \JR::d2i((\JR::f32($scaleX * \JR::f32($width)))), \JR::d2i((\JR::f32($scaleY * \JR::f32($height)))), $mutable);
        $originalImageArray[0] = $scaledImage;
    }
}

\org\allbinary\media\image\ImageScaleUtil::jclinit();

