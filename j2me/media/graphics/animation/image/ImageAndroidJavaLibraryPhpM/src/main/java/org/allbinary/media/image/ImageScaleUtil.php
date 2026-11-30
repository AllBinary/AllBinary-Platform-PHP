<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageScaleUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $anchor = 0;
    public $imageBasicArrayList = null;
    public $scaledImageBasicArrayList = null;
    public $scaleXBasicArrayList = null;
    public $scaleYBasicArrayList = null;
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
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        $this->imageBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->scaledImageBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->scaleXBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->scaleYBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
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
        $scaleX = \JR::f32(\JR::ddiv($scaleNominatorX, $scaleDenominatorX));
        $scaleY = \JR::f32(\JR::ddiv($scaleNominatorY, $scaleDenominatorY));
        return $this->createImage_5($imageCache, $originalImage, $scaleX, $scaleY, $cached);
    }
    public function createImage_5($imageCache, $originalImage, $scaleX, $scaleY, $cached) {
        $originalAndroidImage = $originalImage;
        $originalBitmap = $originalAndroidImage->getBitmap_0();
        $width = \JR::d2i((\JR::f32(\JR::f32($originalBitmap->getWidth_0()) * $scaleX)));
        $height = \JR::d2i((\JR::f32(\JR::f32($originalBitmap->getHeight_0()) * $scaleY)));
        $index = $this->imageBasicArrayList->indexOf_1($originalImage);
        $alreadyAvailable = false;
        if (($index >= 0)) {
            $scaleX2Float = $this->scaleXBasicArrayList->get_1($index);
            $scaleX2 = \JN::floatValue_0($scaleX2Float);
            $scaleY2Float = $this->scaleYBasicArrayList->get_1($index);
            $scaleY2 = \JN::floatValue_0($scaleY2Float);
            if ((($scaleX2 == $scaleX) && ($scaleY2 == $scaleY))) {
                $alreadyAvailable = true;
            }
        }
        if ($alreadyAvailable) {
            return $this->scaledImageBasicArrayList->get_1($index);
        } else {
            $scaledImage = $this->getScaledImage_7($imageCache, $originalImage, $scaleX, $scaleY, $width, $height, $cached);
            $this->imageBasicArrayList->add_1($originalImage);
            $this->scaledImageBasicArrayList->add_1($scaledImage);
            $this->scaleXBasicArrayList->add_1($scaleX);
            $this->scaleYBasicArrayList->add_1($scaleY);
            return $scaledImage;
        }
    }
    public function getScaledImage_7($imageCache, $originalImage, $scaleX, $scaleY, $width, $height, $cached) {
        $image = \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
        if ($cached) {
            $image = $imageCache->get_3(\JR::getClass($this)->getName_0(), $width, $height);
        } else {
            $image = $imageCache->get_3($this->commonStrings->CREATE_IMAGE, $width, $height);
        }
        if ($image->isMutable_0()) {
            $matrix = (new \android\graphics\Matrix())->jinit_Matrix_0();
            $this->scale_4($image, $matrix, $scaleX, $scaleY);
            $image->getGraphics_0()->drawImage_4($originalImage, 0, 0, $this->anchor);
            return $image;
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not Mutable'));
        }
    }
    public function scale_4($image, $matrix, $scaleX, $scaleY) {
        $matrix->setScale_2($scaleX, $scaleY);
        $canvas = ($image)->getCanvas_0();
        $canvas->concat_1($matrix);
    }
}

\org\allbinary\media\image\ImageScaleUtil::jclinit();

