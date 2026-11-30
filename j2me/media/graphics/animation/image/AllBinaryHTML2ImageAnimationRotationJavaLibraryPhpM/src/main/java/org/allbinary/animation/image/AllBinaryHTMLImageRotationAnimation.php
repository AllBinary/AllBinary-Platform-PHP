<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AllBinaryHTMLImageRotationAnimation extends \org\allbinary\animation\image\ImageBaseRotationAnimation {
    public $imageRotationUtil = null;
    public $imageModifierUtil = null;
    public $originalImage = null;
    public $twoImages = null;
    public $canvasSurfaceArray = null;
    public $imageToShow = null;
    public $bufferedImageIndex = 0;
    public $alphaProcessor = null;
    public static $jci_AllBinaryHTMLImageRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryHTMLImageRotationAnimation) {
            return;
        }
        self::$jci_AllBinaryHTMLImageRotationAnimation = true;
    }

    public function initFields_AllBinaryHTMLImageRotationAnimation() {
        $this->imageRotationUtil = \org\allbinary\media\image\ImageRotationUtil::getInstance_0();
        $this->imageModifierUtil = \org\allbinary\media\image\ImageModifierUtil::getInstanceOrCreate_0();
        $this->twoImages = \JR::newArray(2, null);
        $this->canvasSurfaceArray = \JR::newArray(2, null);
        $this->alphaProcessor = \org\allbinary\animation\image\AlphaBaseProcessor::getInstance_0();
        return $this;
    }
    public function jinit_AllBinaryHTMLImageRotationAnimation_5($originalImage, $image, $angleInfo, $totalAngle, $animationBehavior) {
        $this->jinit_ImageBaseRotationAnimation_4($image, $angleInfo, $totalAngle, $animationBehavior);
        $this->initFields_AllBinaryHTMLImageRotationAnimation();
        $this->originalImage = $originalImage;
        $this->imageToShow = $image;
        $this->twoImages[0] = $image;
        $this->twoImages[1] = \org\allbinary\media\image\ImageCopyUtil::getInstance_0()->createImage_1($image);
        $this->canvasSurfaceArray[0] = $this->getCanvasSurface_1($this->twoImages[0]);
        $this->canvasSurfaceArray[1] = $this->getCanvasSurface_1($this->twoImages[1]);
        return $this;
    }
    public function getCanvasSurface_1($image) {
        $htmlImage = $image;
        $canvasImage = $htmlImage->getImage_0();
        $playN = \playn\core\PlayN::getInstance_0();
        $htmlGraphics = $playN->graphics_0();
        $canvas = $htmlGraphics->get_1($canvasImage);
        $canvas->translate_2(\JR::idiv($this->originalImage->getWidth_0(), 2), \JR::idiv($this->originalImage->getHeight_0(), 2));
        return $canvas;
    }
    public function setBasicColorP_1($basicColor) {
        $changed = false;
        if ((($this->getBasicColorP_0() === null) || (\JV::intValue_0($this->getBasicColorP_0()) != $basicColor->intValue_0()))) {
            $changed = true;
        }
        parent::setBasicColorP_1($basicColor);
        if ($changed) {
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
    public function nextRotation_0() {
        parent::nextRotation_0();
        $this->updateImage_0();
    }
    public function previousRotation_0() {
        parent::previousRotation_0();
        $this->updateImage_0();
    }
    public function updateImage_0() {
        $canvasSurface = $this->canvasSurfaceArray[$this->bufferedImageIndex];
        $canvasSurface->save_0();
        $this->imageRotationUtil->rotateImageCanvasSurfaceClear_4($this->originalImage, $this->twoImages[$this->bufferedImageIndex], $canvasSurface, \JR::i32($this->angleInfo->getAngle_0() + 90));
        $this->alphaProcessor->setAlpha_4($this->imageModifierUtil, $this->originalImage, $this->twoImages[$this->bufferedImageIndex], $this->alphaP);
        $this->imageRotationUtil->drawImage_3($this->originalImage, $this->imageToShow, $canvasSurface);
        $canvasSurface->restore_0();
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
}

\org\allbinary\animation\image\AllBinaryHTMLImageRotationAnimation::jclinit();

