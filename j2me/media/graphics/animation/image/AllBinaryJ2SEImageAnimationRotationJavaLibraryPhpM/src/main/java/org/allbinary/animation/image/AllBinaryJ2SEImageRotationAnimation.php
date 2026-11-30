<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AllBinaryJ2SEImageRotationAnimation extends \org\allbinary\animation\image\ImageBaseRotationAnimation {
    public $imageRotationUtil = null;
    public $imageModifierUtil = null;
    public $realOriginalImage = null;
    public $originalImageArray = null;
    public $twoImages = null;
    public $imageToShow = null;
    public $bufferedImageIndex = 0;
    public $lastScaleX = 0.0;
    public $lastScaleY = 0.0;
    public $scaleX = 0.0;
    public $scaleY = 0.0;
    public $maxScaleX = 0.0;
    public $maxScaleY = 0.0;
    public $alphaProcessor = null;
    public $setColorProcessor = null;
    public $changeColorProcessor = null;
    public $scaleProcessor = null;
    public static $jci_AllBinaryJ2SEImageRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryJ2SEImageRotationAnimation) {
            return;
        }
        self::$jci_AllBinaryJ2SEImageRotationAnimation = true;
    }

    public function initFields_AllBinaryJ2SEImageRotationAnimation() {
        $this->imageRotationUtil = \org\allbinary\media\image\ImageRotationUtil::getInstance_0();
        $this->imageModifierUtil = \org\allbinary\media\image\ImageModifierUtil::getInstanceOrCreate_0();
        $this->originalImageArray = \JR::newArray(1, null);
        $this->twoImages = \JR::newArray(2, null);
        $this->lastScaleX = \JR::f32(1.0);
        $this->lastScaleY = \JR::f32(1.0);
        $this->scaleX = \JR::f32(1.0);
        $this->scaleY = \JR::f32(1.0);
        $this->alphaProcessor = \org\allbinary\animation\image\ModifierBaseProcessor::getInstance_0();
        $this->setColorProcessor = \org\allbinary\animation\image\ModifierBaseProcessor::getInstance_0();
        $this->changeColorProcessor = \org\allbinary\animation\image\ModifierBaseProcessor::getInstance_0();
        $this->scaleProcessor = \org\allbinary\animation\image\ScaleProcessor::getInstance_0();
        return $this;
    }
    public function jinit_AllBinaryJ2SEImageRotationAnimation_5($originalImage, $image, $angleInfo, $totalAngle, $animationBehavior) {
        $this->jinit_ImageBaseRotationAnimation_4($image, $angleInfo, $totalAngle, $animationBehavior);
        $this->initFields_AllBinaryJ2SEImageRotationAnimation();
        $this->realOriginalImage = $originalImage;
        $this->originalImageArray[0] = $originalImage;
        $this->imageToShow = $image;
        $this->twoImages[0] = $image;
        $this->twoImages[1] = \org\allbinary\media\image\ImageCopyUtil::getInstance_0()->createImageForRotation_1($image);
        return $this;
    }
    public function setBasicColorP_1($basicColor) {
        $changed = false;
        if ((($this->getBasicColorP_0() === null) || (\JV::intValue_0($this->getBasicColorP_0()) != $basicColor->intValue_0()))) {
            $changed = true;
        }
        parent::setBasicColorP_1($basicColor);
        if ($changed) {
            $this->setColorProcessor = \org\allbinary\animation\image\SetColorProcessor::getInstance_0();
            $this->updateImage_0();
        }
    }
    public function changeBasicColor_1($basicColor) {
        $changed = false;
        if ((($this->getChangeBasicColor_0() === null) || (\JV::intValue_0($this->getChangeBasicColor_0()) != $basicColor->intValue_0()))) {
            $changed = true;
        }
        parent::changeBasicColor_1($basicColor);
        if ($changed) {
            $this->changeColorProcessor = \org\allbinary\animation\image\ChangeColorProcessor::getInstance_0();
            $this->updateImage_0();
        }
    }
    public function setAlpha_1($alpha) {
        $changed = false;
        if (($this->alphaP != $alpha)) {
            $changed = true;
        }
        parent::setAlpha_1($alpha);
        if ($changed) {
            $this->alphaProcessor = \org\allbinary\animation\image\AlphaProcessor::getInstance_0();
            $this->updateImage_0();
        }
    }
    public function setScale_2($scaleX, $scaleY) {
        $this->scaleX = $scaleX;
        $this->scaleY = $scaleY;
        if ((($this->scaleX != $this->lastScaleX) || ($this->scaleY != $this->lastScaleY))) {
            $this->scaleProcessor->update_8($this->realOriginalImage, $this->originalImageArray, $this->twoImages, $this->bufferedImageIndex, $this->scaleX, $this->scaleY, $this->maxScaleX, $this->maxScaleY);
            $this->updateImage_0();
        }
        $this->lastScaleX = $this->scaleX;
        $this->lastScaleY = $this->scaleY;
    }
    public function setMaxScale_2($maxScaleX, $maxScaleY) {
        $this->maxScaleX = $maxScaleX;
        $this->maxScaleY = $maxScaleY;
        $this->scaleProcessor->update_8($this->realOriginalImage, $this->originalImageArray, $this->twoImages, $this->bufferedImageIndex, $this->scaleX, $this->scaleY, $this->maxScaleX, $this->maxScaleY);
        $this->updateImage_0();
    }
    public function nextRotation_0() {
        parent::nextRotation_0();
        $this->updateImage_0();
    }
    public function previousRotation_0() {
        parent::previousRotation_0();
        $this->updateImage_0();
    }
    public function updateImage_0() {
        $this->imageRotationUtil->rotateImage_3($this->originalImageArray[0], $this->twoImages[$this->bufferedImageIndex], \JR::i32($this->angleInfo->getAngle_0() + 90));
        $this->alphaProcessor->updateAlpha_5($this->imageModifierUtil, \javax\microedition\lcdui\NullImage::$NULL_IMAGE, $this->twoImages[$this->bufferedImageIndex], 0, $this->alphaP);
        $this->setColorProcessor->updateColor_5($this->imageModifierUtil, \javax\microedition\lcdui\NullImage::$NULL_IMAGE, $this->twoImages[$this->bufferedImageIndex], 0, $this->basicColor);
        $this->changeColorProcessor->updateColor_5($this->imageModifierUtil, \javax\microedition\lcdui\NullImage::$NULL_IMAGE, $this->twoImages[$this->bufferedImageIndex], 0, $this->changeBasicColorP);
        $this->swap_0();
    }
    public function setFrame_1($index) {
        parent::setFrame_1($index);
        $this->updateImage_0();
    }
    public function swap_0() {
        $this->imageToShow = $this->twoImages[$this->bufferedImageIndex];
        if (($this->bufferedImageIndex == 0)) {
            $this->bufferedImageIndex = 1;
        } else {
            $this->bufferedImageIndex = 0;
        }
    }
    public function paintXY_3($graphics, $x, $y) {
        $graphics->drawImage_4($this->imageToShow, $x, $y, $this->anchor);
    }
    public function close_0() {
        parent::close_0();
        $disposalUtil = \org\allbinary\DisposalUtil::getInstance_0();
        $size2 = \count($this->twoImages);
        $index = 0;
        for (; ($index < $size2); $index = \JR::i32($index + 1)) {
            $disposalUtil->disposeImage_1($this->twoImages[$index]);
        }
        $size = \count($this->originalImageArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $disposalUtil->disposeImage_1($this->originalImageArray[$index]);
        }
        $disposalUtil->disposeImage_1($this->realOriginalImage);
        $disposalUtil->disposeImage_1($this->imageToShow);
    }
    public function finalize_0() {
        parent::finalize_0();
        $disposalUtil = \org\allbinary\DisposalUtil::getInstance_0();
        $size2 = \count($this->twoImages);
        $index = 0;
        for (; ($index < $size2); $index = \JR::i32($index + 1)) {
            $disposalUtil->disposeImage_1($this->twoImages[$index]);
        }
        $size = \count($this->originalImageArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $disposalUtil->disposeImage_1($this->originalImageArray[$index]);
        }
        $disposalUtil->disposeImage_1($this->realOriginalImage);
        $disposalUtil->disposeImage_1($this->imageToShow);
    }
}

\org\allbinary\animation\image\AllBinaryJ2SEImageRotationAnimation::jclinit();

