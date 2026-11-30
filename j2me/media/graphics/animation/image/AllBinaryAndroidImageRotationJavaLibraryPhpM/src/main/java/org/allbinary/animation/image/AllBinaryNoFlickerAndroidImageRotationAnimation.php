<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AllBinaryNoFlickerAndroidImageRotationAnimation extends \org\allbinary\animation\image\ImageBaseRotationAnimation {
    public $imageModifierUtil = null;
    public $androidImageUtil = null;
    public $matrix = null;
    public $halfWidth = 0;
    public $halfHeight = 0;
    public $increment = 0;
    public $originalImage = null;
    public $twoImages = null;
    public $imageToShow = null;
    public $bufferedImageIndex = 0;
    public static $jci_AllBinaryNoFlickerAndroidImageRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryNoFlickerAndroidImageRotationAnimation) {
            return;
        }
        self::$jci_AllBinaryNoFlickerAndroidImageRotationAnimation = true;
    }

    public function initFields_AllBinaryNoFlickerAndroidImageRotationAnimation() {
        $this->imageModifierUtil = \org\allbinary\media\image\ImageModifierUtil::getInstanceOrCreate_0();
        $this->androidImageUtil = \org\allbinary\media\image\AndroidImageUtil::getInstance_0();
        $this->matrix = (new \android\graphics\Matrix())->jinit_Matrix_0();
        $this->twoImages = \JR::newArray(2, null);
        return $this;
    }
    public function jinit_AllBinaryNoFlickerAndroidImageRotationAnimation_5($originalImage, $image, $angleInfo, $totalAngle, $animationBehavior) {
        $this->jinit_ImageBaseRotationAnimation_4($image, $angleInfo, $totalAngle, $animationBehavior);
        $this->initFields_AllBinaryNoFlickerAndroidImageRotationAnimation();
        $this->originalImage = $originalImage;
        $this->halfWidth = (\JR::shr($image->getWidth_0(), 1));
        $this->halfHeight = (\JR::shr($image->getHeight_0(), 1));
        $this->increment = ($this->angleInfo->getAngleIncrementInfo_0()->getAngleIncrement_0());
        $this->imageToShow = $image;
        $this->twoImages[0] = $image;
        $this->twoImages[1] = \org\allbinary\media\image\ImageCopyUtil::getInstance_0()->createImage_1($image);
        return $this;
    }
    public function setBasicColorP_1($basicColor) {
        $changed = false;
        if ((($this->getBasicColorP_0() === null) || (\JV::intValue_0($this->getBasicColorP_0()) != $basicColor->intValue_0()))) {
            $this->imageModifierUtil->setColor_4($this->originalImage, $this->imageToShow, 0, $basicColor);
            $changed = true;
        }
        parent::setBasicColorP_1($basicColor);
        if ($changed) {
            $this->matrix->setRotate_3(\JR::f32(0.0), \JR::f32($this->halfWidth), \JR::f32($this->halfHeight));
            $this->updateImage_0();
        }
    }
    public function changeBasicColor_1($basicColor) {
        $this->setBasicColorP_1($basicColor);
    }
    public function setAlpha_1($alpha) {
        $changed = false;
        if (($this->alphaP != $alpha)) {
            $changed = true;
        }
        parent::setAlpha_1($alpha);
        $this->imageModifierUtil->setAlpha_4($this->originalImage, $this->imageToShow, 0, $this->alphaP);
        if ($changed) {
            $this->matrix->setRotate_3(\JR::f32(0.0), \JR::f32($this->halfWidth), \JR::f32($this->halfHeight));
            $this->updateImage_0();
        }
    }
    public function nextRotation_0() {
        parent::nextRotation_0();
        $this->matrix->setRotate_3(\JR::f32($this->increment), \JR::f32($this->halfWidth), \JR::f32($this->halfHeight));
        $this->updateImage_0();
    }
    public function previousRotation_0() {
        parent::previousRotation_0();
        $this->matrix->setRotate_3(\JR::f32((-$this->increment)), \JR::f32($this->halfWidth), \JR::f32($this->halfHeight));
        $this->updateImage_0();
    }
    public function updateImage_0() {
        $this->androidImageUtil->rotate_4($this->twoImages[$this->bufferedImageIndex], $this->originalImage, $this->matrix, $this->imageModifierUtil->paint);
        $this->swap_0();
    }
    public function setFrame_1($index) {
        $currentFrame = $this->circularIndexUtil->getIndex_0();
        $this->circularIndexUtil->setIndex_1($index);
        $newFrame = $this->circularIndexUtil->getIndex_0();
        $this->angleInfo->adjustAngle_1($newFrame);
        $this->matrix->setRotate_3(\JR::f32(\JR::f32((\JR::i32($newFrame - $currentFrame))) * \JR::f32($this->increment)), \JR::f32($this->halfWidth), \JR::f32($this->halfHeight));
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
}

\org\allbinary\animation\image\AllBinaryNoFlickerAndroidImageRotationAnimation::jclinit();

