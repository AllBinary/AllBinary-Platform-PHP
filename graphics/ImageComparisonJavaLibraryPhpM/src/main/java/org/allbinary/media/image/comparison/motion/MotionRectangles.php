<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\motion;

class MotionRectangles extends \java\lang\Object_ {
    public $name = null;
    public $rectangleVector = null;
    public $imageComparisonResult = null;
    public $MAX_PIXEL_DISTANCE_THRESHOLD = 0;
    public static $jci_MotionRectangles = false;

    public static function jclinit() {
        if (self::$jci_MotionRectangles) {
            return;
        }
        self::$jci_MotionRectangles = true;
    }

    public function initFields_MotionRectangles() {
        $this->MAX_PIXEL_DISTANCE_THRESHOLD = 2;
        return $this;
    }
    public function jinit_MotionRectangles_2($name, $imageComparisonResult) {
        $this->jinit_Object_0();
        $this->initFields_MotionRectangles();
        $this->name = $name;
        $this->setImageComparisonResult_1($imageComparisonResult);
        $this->setVector_1((new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
        return $this;
    }
    public function getVector_0() {
        return $this->rectangleVector;
    }
    public function setVector_1($rectangleVector) {
        $this->rectangleVector = $rectangleVector;
    }
    public function getName_0() {
        return $this->name;
    }
    public function getImageComparisonResult_0() {
        return $this->imageComparisonResult;
    }
    public function setImageComparisonResult_1($imageComparisonResult) {
        $this->imageComparisonResult = $imageComparisonResult;
    }
}

\org\allbinary\media\image\comparison\motion\MotionRectangles::jclinit();

