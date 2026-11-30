<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ImageSegmentAnimation extends \org\allbinary\animation\image\ImageAnimation {
    public $startX = 0;
    public $startY = 0;
    public $drawWidth = 0;
    public $drawHeight = 0;
    public $circularIndexUtil = null;
    public $sequenceArray = null;
    public static $jci_ImageSegmentAnimation = false;

    public static function jclinit() {
        if (self::$jci_ImageSegmentAnimation) {
            return;
        }
        self::$jci_ImageSegmentAnimation = true;
    }

    public function initFields_ImageSegmentAnimation() {
        return $this;
    }
    public function jinit_ImageSegmentAnimation_3($image, $sequenceArray, $animationBehavior) {
        $this->jinit_ImageAnimation_2($image, $animationBehavior);
        $this->initFields_ImageSegmentAnimation();
        $this->startX = 0;
        $this->startY = 0;
        $this->drawWidth = $this->getImage_0()->getWidth_0();
        $this->drawHeight = $this->getImage_0()->getHeight_0();
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1($this->drawHeight);
        $this->sequenceArray = $sequenceArray;
        return $this;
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
        return $this->circularIndexUtil->getSize_0();
    }
    public function setSequence_1($sequenceArray) {
        $this->sequenceArray = $sequenceArray;
    }
    public function getSequence_0() {
        return $this->sequenceArray;
    }
    public function paintXY_3($graphics, $x, $y) {
    }
    public function getStartX_0() {
        return $this->startX;
    }
    public function setStartX_1($startX) {
        $this->startX = $startX;
    }
    public function getStartY_0() {
        return $this->startY;
    }
    public function setStartY_1($startY) {
        $this->startY = $startY;
    }
    public function getDrawWidth_0() {
        return $this->drawWidth;
    }
    public function setDrawWidth_1($drawWidth) {
        $this->drawWidth = $drawWidth;
    }
    public function getDrawHeight_0() {
        return $this->drawHeight;
    }
    public function setDrawHeight_1($drawHeight) {
        $this->drawHeight = $drawHeight;
    }
}

\org\allbinary\animation\image\ImageSegmentAnimation::jclinit();

