<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageModifierUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $resourceCallbackStrings = null;
    public $playnUtil = null;
    public $alphaArray = null;
    public static $jci_ImageModifierUtil = false;

    public static function jclinit() {
        if (self::$jci_ImageModifierUtil) {
            return;
        }
        self::$jci_ImageModifierUtil = true;
    }

    public function initFields_ImageModifierUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->resourceCallbackStrings = \org\microemu\device\ResourceCallbackStrings::getInstance_0();
        $this->playnUtil = \playn\html\HTMLPlaynUtil::getInstance_0();
        return $this;
    }

    public function jinit_ImageModifierUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageModifierUtil();
        return $this;
    }
    public static function getInstanceOrCreate_0() {
        return (new \org\allbinary\media\image\ImageModifierUtil())->jinit_ImageModifierUtil_0();
    }
    public function setColor_4($unusedOriginalImage, $image, $imageIndex, $basicColor) {
    }
    public function changeColor_4($unusedOriginalImage, $image, $imageIndex, $basicColor) {
    }
    public function setAlpha_4($originalImage, $image, $imageIndex, $alpha) {
        $alphaF = \JR::f32($alpha);
        $alphaFloat = \JR::f32(\JR::ddiv($alphaF, 255.0));
        $this->setAlphaF_4($originalImage, $image, $imageIndex, $alphaFloat);
    }
    public function setAlphaF_4($originalImage, $image, $imageIndex, $alpha) {
        if ($this->alphaArray[$imageIndex]) {
            $this->alphaArray[$imageIndex] = false;
            $this->setAlpha2_4($originalImage, $image, $imageIndex, $alpha);
        }
    }
    public function setAlpha2_4($originalImage, $image, $imageIndex, $alpha) {
        $htmlImage = $image;
        $canvasImage = $htmlImage->getImage_0();
        $originalPlaynImage = ($originalImage)->getImage_0();
        $canvas = $this->playnUtil->getCanvas_1($canvasImage);
        $canvas->clear_0();
        $canvas->setAlpha_1($alpha);
        $canvas->draw_3($originalPlaynImage, 0, 0);
    }
    public function setAlpha3_2($image, $alpha) {
        $alphaF = $alpha;
        $alphaFloat = \JR::f32(\JR::ddiv($alphaF, 255.0));
        $htmlImage = $image;
        $canvasImage = $htmlImage->getImage_0();
        $canvas = $this->playnUtil->getCanvas_1($canvasImage);
        $canvas->setAlpha_1($alphaFloat);
    }
    public function getImageArray_1($originalImageArray) {
        $size = \count($originalImageArray);
        $this->alphaArray = \JR::newArray($size, false);
        $imageArray = \JR::newArray($size, null);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $imageArray[$index] = $originalImageArray[$index];
            $this->handleImage_3($imageArray, $index, $originalImageArray[$index]);
        }
        return $imageArray;
    }
    public function handleImage_3($imageArray, $index, $image) {
        $image3 = ($image)->getImage_0();
        if (($image3 !== null)) {
            if ((($image3->isReady_0() || (\JR::arith('PLUS', $image3->width_0(), $image3->height_0()) <= 0)) || (\JR::same($image->getName_0(), $this->resourceCallbackStrings->FROM_DATA)))) {
                $this->copy_4($imageArray, $index, $image, $image3);
            } else {
                $callback = (new \org\allbinary\media\image\ImageModifierUtil_ImageCopyCallback())->jinit_ImageModifierUtil_ImageCopyCallback_5($this, $this, $imageArray, $index, $image, $image3);
                $image3->addCallback_1($callback);
            }
        } else {
            $this->logUtil->putF_3((\JR::s($this->resourceCallbackStrings->NULL) . \JR::bstr($image->isMutable_0())), $this, $this->resourceCallbackStrings->HANDLE_IMAGE);
        }
    }
    public function copy_4($imageArray, $index, $image, $image3) {
        try {
            $image2 = \javax\microedition\lcdui\Image::createImageWH_2(\JR::d2i($image3->width_0()), \JR::d2i($image3->height_0()));
            $graphics = $image2->getGraphics_0();
            $graphics->drawImage_4($image, 0, 0, \org\allbinary\graphics\Anchor::$TOP_LEFT);
            $imageArray[$index] = $image2;
        } catch (\Throwable $jxN82017) {
            $jcN82017 = \JR::caught($jxN82017);
            if (($jcN82017 instanceof \java\lang\Exception)) {
                $e = $jcN82017;
            $this->logUtil->putF_3((\JR::s($this->commonStrings->EXCEPTION_LABEL) . \JR::s($this->resourceCallbackStrings->DONE)), $this, $this->resourceCallbackStrings->HANDLE_IMAGE);
            } else {
                throw $jxN82017;
            }
        }
    }
    public function reset_0() {
        $size = \count($this->alphaArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->alphaArray[$index] = true;
        }
    }
}

class ImageModifierUtil_ImageCopyCallback extends \java\lang\Object_ implements \playn\core\Callback {
    public $jouter = null;
    public $imageModifierUtil = null;
    public $imageArray = null;
    public $index = 0;
    public $image = null;
    public $image3 = null;
    public static $jci_ImageModifierUtil_ImageCopyCallback = false;

    public static function jclinit() {
        if (self::$jci_ImageModifierUtil_ImageCopyCallback) {
            return;
        }
        self::$jci_ImageModifierUtil_ImageCopyCallback = true;
    }

    public function initFields_ImageModifierUtil_ImageCopyCallback() {
        return $this;
    }
        public function jinit_ImageModifierUtil_ImageCopyCallback_5($jouter, $imageModifierUtil, $imageArray, $index, $image, $image3) {
            $this->jouter = $jouter;
            $this->jinit_Object_0();
            $this->initFields_ImageModifierUtil_ImageCopyCallback();
            $this->imageModifierUtil = $imageModifierUtil;
            $this->imageArray = $imageArray;
            $this->index = $index;
            $this->image = $image;
            $this->image3 = $image3;
            return $this;
        }
        public function onSuccess_1($resource) {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $resourceCallbackStrings = $this->imageModifierUtil->resourceCallbackStrings;
            $logUtil->putF_3((\JR::s($resourceCallbackStrings->DONE) . \JR::s($this->image->getName_0())), $this, $resourceCallbackStrings->HANDLE_IMAGE);
            $this->imageModifierUtil->copy_4($this->imageArray, $this->index, $this->image, $this->image3);
        }
        public function onFailure_1($e) {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $resourceCallbackStrings = $this->imageModifierUtil->resourceCallbackStrings;
            $logUtil->put_4((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->imageModifierUtil->commonStrings->EXCEPTION_LABEL)->append_1($resourceCallbackStrings->ERROR)->append_1($this->image->getName_0())->toString_0(), $this, $resourceCallbackStrings->HANDLE_IMAGE, $e);
        }
}

\org\allbinary\media\image\ImageModifierUtil::jclinit();
\org\allbinary\media\image\ImageModifierUtil_ImageCopyCallback::jclinit();

