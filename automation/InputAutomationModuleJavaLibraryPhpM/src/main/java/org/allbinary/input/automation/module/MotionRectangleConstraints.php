<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module;

class MotionRectangleConstraints extends \java\lang\Object_ implements \org\allbinary\media\image\comparison\motion\MotionRectangleConstraintsInterface {
    public $minDimension = null;
    public $maxDimension = null;
    public $maxMotionRectangles = 0;
    public $minArea = 0;
    public static $jci_MotionRectangleConstraints = false;

    public static function jclinit() {
        if (self::$jci_MotionRectangleConstraints) {
            return;
        }
        self::$jci_MotionRectangleConstraints = true;
    }

    public function initFields_MotionRectangleConstraints() {
        return $this;
    }
    public function jinit_MotionRectangleConstraints_0() {
        $this->jinit_Object_0();
        $this->initFields_MotionRectangleConstraints();
        return $this;
    }
    public function getMinDimension_0() {
        return $this->minDimension;
    }
    public function getMaxDimension_0() {
        return $this->maxDimension;
    }
    public function isTooSmall_1($rectangle) {
        if ((($rectangle->width < $this->getMinDimension_0()->width) || ($rectangle->height < $this->getMinDimension_0()->height))) {
            return true;
        } else {
            return false;
        }
    }
    public function isAreaTooSmall_1($rectangle) {
        if ((\JR::i32($rectangle->width * $rectangle->height) < $this->getMinArea_0())) {
            return true;
        } else {
            return false;
        }
    }
    public function isTooBig_1($rectangle) {
        if ((($rectangle->width > $this->getMaxDimension_0()->width) || ($rectangle->height > $this->getMaxDimension_0()->height))) {
            return true;
        } else {
            return false;
        }
    }
    public function isValid_3($frame, $bufferedImage, $rectangle) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setMinDimension_1($minDimension) {
        $this->minDimension = $minDimension;
    }
    public function setMaxDimension_1($maxDimension) {
        $this->maxDimension = $maxDimension;
    }
    public function getMaxMotionRectangles_0() {
        return $this->maxMotionRectangles;
    }
    public function setMaxMotionRectangles_1($maxMotionRectangles) {
        $this->maxMotionRectangles = $maxMotionRectangles;
    }
    public function getMinArea_0() {
        return $this->minArea;
    }
    public function setMinArea_1($minArea) {
        $this->minArea = $minArea;
    }
}

\org\allbinary\input\automation\module\MotionRectangleConstraints::jclinit();

