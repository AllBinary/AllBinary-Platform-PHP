<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ImageArrayAnimation extends \org\allbinary\animation\IndexedAnimation {
    public $imageArray = null;
    public $totalFrames = 0;
    public $circularIndexUtil = null;
    public $anchor = 0;
    public static $jci_ImageArrayAnimation = false;

    public static function jclinit() {
        if (self::$jci_ImageArrayAnimation) {
            return;
        }
        self::$jci_ImageArrayAnimation = true;
    }

    public function initFields_ImageArrayAnimation() {
        $this->imageArray = \javax\microedition\lcdui\NullImage::$NULL_IMAGE_ARRAY;
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::$NULL_CIRCULAR_INDEX_UTIL;
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public function jinit_ImageArrayAnimation_2($imageArray, $animationBehavior) {
        $this->jinit_IndexedAnimation_1($animationBehavior);
        $this->initFields_ImageArrayAnimation();
        $this->setImageArray_1($imageArray);
        return $this;
    }
    public function getAnimationSize_0() {
        return $this->getSize_0();
    }
    public function nextFrame_0() {
        $this->circularIndexUtil->next_0();
    }
    public function previousFrame_0() {
        $this->circularIndexUtil->previous_0();
    }
    public function setFrame_1($index) {
        $this->circularIndexUtil->setIndex_1($index);
    }
    public function getFrame_0() {
        return $this->circularIndexUtil->getIndex_0();
    }
    public function getSize_0() {
        return $this->totalFrames;
    }
    public function setSequence_1($sequence) {
    }
    public function getSequence_0() {
        return \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0();
    }
    public function getImage_1($index) {
        return $this->imageArray[$index];
    }
    public function getImageArray_0() {
        return $this->imageArray;
    }
    public function setImageArray_1($imageArray) {
        $this->imageArray = $imageArray;
        $this->totalFrames = \count($imageArray);
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1($this->totalFrames);
    }
    public function paintXY_3($graphics, $x, $y) {
        $graphics->drawImage_4($this->imageArray[$this->circularIndexUtil->getIndex_0()], $x, $y, $this->anchor);
    }
}

\org\allbinary\animation\image\ImageArrayAnimation::jclinit();

