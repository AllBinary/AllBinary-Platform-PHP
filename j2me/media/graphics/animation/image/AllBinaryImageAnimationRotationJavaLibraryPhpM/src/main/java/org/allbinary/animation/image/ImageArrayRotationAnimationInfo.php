<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ImageArrayRotationAnimationInfo extends \java\lang\Object_ {
    public $imageArray = null;
    public $angleIncrement = 0;
    public $totalAngle = 0;
    public $dx = 0;
    public $dy = 0;
    public static $jci_ImageArrayRotationAnimationInfo = false;

    public static function jclinit() {
        if (self::$jci_ImageArrayRotationAnimationInfo) {
            return;
        }
        self::$jci_ImageArrayRotationAnimationInfo = true;
    }

    public function initFields_ImageArrayRotationAnimationInfo() {
        return $this;
    }
    public function jinit_ImageArrayRotationAnimationInfo_5($imageArray, $angleIncrement, $totalAngle, $dx, $dy) {
        $this->jinit_Object_0();
        $this->initFields_ImageArrayRotationAnimationInfo();
        $this->imageArray = $imageArray;
        $this->angleIncrement = $angleIncrement;
        $this->totalAngle = $totalAngle;
        $this->dx = $dx;
        $this->dy = $dy;
        return $this;
    }
    public function setImageArray_1($imageArray) {
        $this->imageArray = $imageArray;
    }
    public function getImageArray_0() {
        return $this->imageArray;
    }
    public function getAngleInfoP_0() {
        return \org\allbinary\math\AngleInfo::getInstance_1(\JR::i16($this->angleIncrement));
    }
    public function setTotalAngle_1($totalAngle) {
        $this->totalAngle = $totalAngle;
    }
    public function getTotalAngle_0() {
        return $this->totalAngle;
    }
    public function setDx_1($dx) {
        $this->dx = $dx;
    }
    public function getDx_0() {
        return $this->dx;
    }
    public function setDy_1($dy) {
        $this->dy = $dy;
    }
    public function getDy_0() {
        return $this->dy;
    }
}

\org\allbinary\animation\image\ImageArrayRotationAnimationInfo::jclinit();

