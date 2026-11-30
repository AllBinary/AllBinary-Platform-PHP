<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ImageArrayBaseRotationAnimation extends \org\allbinary\animation\RotationAnimation {
    public $imageModifierUtil = null;
    public $originalImageArray = null;
    public $imageArray = null;
    public $currentImage = null;
    public $totalFrames = 0;
    public $anchor = 0;
    public static $jci_ImageArrayBaseRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_ImageArrayBaseRotationAnimation) {
            return;
        }
        self::$jci_ImageArrayBaseRotationAnimation = true;
    }

    public function initFields_ImageArrayBaseRotationAnimation() {
        $this->imageModifierUtil = \org\allbinary\media\image\ImageModifierUtil::getInstanceOrCreate_0();
        $this->imageArray = \javax\microedition\lcdui\NullImage::$NULL_IMAGE_ARRAY;
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public function jinit_ImageArrayBaseRotationAnimation_3($originalImageArray, $angleInfo, $animationBehavior) {
        $this->jinit_RotationAnimation_3($angleInfo, \org\allbinary\util\CircularIndexUtil::createInstance_1(\JR::idiv(360, $angleInfo->getAngleIncrementInfo_0()->getAngleIncrement_0())), $animationBehavior);
        $this->initFields_ImageArrayBaseRotationAnimation();
        $this->originalImageArray = $originalImageArray;
        $this->setImageArray_1($this->imageModifierUtil->getImageArray_1($originalImageArray));
        $this->currentImage = $this->imageArray[$this->circularIndexUtil->getIndex_0()];
        return $this;
    }
    public function getAnimationSize_0() {
        return $this->getSize_0();
    }
    public function setAlpha_1($alpha) {
        if (($this->alphaP != $alpha)) {
            parent::setAlpha_1($alpha);
            $this->imageModifierUtil->reset_0();
            $index = $this->circularIndexUtil->getIndex_0();
            $this->imageModifierUtil->setAlpha_4($this->originalImageArray[$index], $this->imageArray[$index], $index, $this->alphaP);
        }
    }
    public function nextRotation_0() {
        parent::nextRotation_0();
        $index = $this->circularIndexUtil->getIndex_0();
        $this->imageModifierUtil->setAlpha_4($this->originalImageArray[$index], $this->imageArray[$index], $index, $this->alphaP);
        $this->currentImage = $this->imageArray[$index];
    }
    public function previousRotation_0() {
        parent::previousRotation_0();
        $index = $this->circularIndexUtil->getIndex_0();
        $this->imageModifierUtil->setAlpha_4($this->originalImageArray[$index], $this->imageArray[$index], $index, $this->alphaP);
        $this->currentImage = $this->imageArray[$index];
    }
    public function setFrame_1($index2) {
        parent::setFrame_1($index2);
        $index = $this->circularIndexUtil->getIndex_0();
        $this->imageModifierUtil->setAlpha_4($this->originalImageArray[$index], $this->imageArray[$index], $index, $this->alphaP);
        $this->currentImage = $this->imageArray[$index];
    }
    public function setSequence_1($sequence) {
    }
    public function getSequence_0() {
        return \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0();
    }
    public function setImageArray_1($imageArray) {
        $this->imageArray = $imageArray;
        $this->totalFrames = \count($imageArray);
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1($this->totalFrames);
    }
    public function paintXY_3($graphics, $x, $y) {
        $graphics->drawImage_4($this->currentImage, $x, $y, $this->anchor);
    }
    public function close_0() {
        $disposalUtil = \org\allbinary\DisposalUtil::getInstance_0();
        $size2 = \count($this->imageArray);
        $index = 0;
        for (; ($index < $size2); $index = \JR::i32($index + 1)) {
            $disposalUtil->disposeImage_1($this->imageArray[$index]);
        }
        $size = \count($this->originalImageArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $disposalUtil->disposeImage_1($this->originalImageArray[$index]);
        }
        $disposalUtil->disposeImage_1($this->currentImage);
    }
    public function finalize_0() {
        $disposalUtil = \org\allbinary\DisposalUtil::getInstance_0();
        $size2 = \count($this->imageArray);
        $index = 0;
        for (; ($index < $size2); $index = \JR::i32($index + 1)) {
            $disposalUtil->disposeImage_1($this->imageArray[$index]);
        }
        $size = \count($this->originalImageArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $disposalUtil->disposeImage_1($this->originalImageArray[$index]);
        }
        $disposalUtil->disposeImage_1($this->currentImage);
    }
}

\org\allbinary\animation\image\ImageArrayBaseRotationAnimation::jclinit();

