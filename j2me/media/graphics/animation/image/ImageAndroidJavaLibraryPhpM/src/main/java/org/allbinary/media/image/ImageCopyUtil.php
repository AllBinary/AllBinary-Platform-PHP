<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageCopyUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $imageCreationUtil = null;
    public $anchor = 0;
    public static $jci_ImageCopyUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageCopyUtil) {
            return;
        }
        self::$jci_ImageCopyUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageCopyUtil())->jinit_ImageCopyUtil_0();
    }

    public function initFields_ImageCopyUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->imageCreationUtil = \org\allbinary\media\image\ImageCreationUtil::getInstance_0();
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageCopyUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageCopyUtil();
        return $this;
    }
    public function createImageForRotation_1($originalImage) {
        return $this->createImage_1($originalImage);
    }
    public function createImage_1($originalImage) {
        $image = $this->imageCreationUtil->createImageWH_2($originalImage->getWidth_0(), $originalImage->getHeight_0());
        if ($image->isMutable_0()) {
            $image->getGraphics_0()->drawImage_4($originalImage, 0, 0, $this->anchor);
            return $image;
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not Mutable'));
        }
    }
    public function createImageScale_3($originalImage, $canvasScale, $resize) {
        $newWidth = \JR::d2i((\JR::f32(\JR::f32($originalImage->getWidth_0()) * $canvasScale)));
        $newHeight = \JR::d2i((\JR::f32(\JR::f32($originalImage->getHeight_0()) * $canvasScale)));
        if ($resize) {
            if (($newWidth < $newHeight)) {
                $newWidth = $newHeight;
            }
            if (($newHeight < $newWidth)) {
                $newHeight = $newWidth;
            }
        }
        $image = $this->imageCreationUtil->createImageWH_2($newWidth, $newHeight);
        if ($image->isMutable_0()) {
            $halfWidthDelta = \JR::idiv((\JR::i32($newWidth - $originalImage->getWidth_0())), 2);
            $halfHeightDelta = \JR::idiv((\JR::i32($newHeight - $originalImage->getHeight_0())), 2);
            $graphics = $image->getGraphics_0();
            $graphics->drawImage_4($originalImage, $halfWidthDelta, $halfHeightDelta, $this->anchor);
            return $image;
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not Mutable'));
        }
    }
}

\org\allbinary\media\image\ImageCopyUtil::jclinit();

