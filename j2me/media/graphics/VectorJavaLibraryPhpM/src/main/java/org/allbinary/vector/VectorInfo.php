<?php
// Generated Code Do Not Modify
namespace org\allbinary\vector;

class VectorInfo extends \java\lang\Object_ {
    public $width = 0;
    public $height = 0;
    public $points = null;
    public $totalFrames = 0;
    public static $jci_VectorInfo = false;

    public static function jclinit() {
        if (self::$jci_VectorInfo) {
            return;
        }
        self::$jci_VectorInfo = true;
    }

    public function initFields_VectorInfo() {
        return $this;
    }
    public function jinit_VectorInfo_4($width, $height, $points, $totalFrames) {
        $this->jinit_Object_0();
        $this->initFields_VectorInfo();
        $this->width = $width;
        $this->height = $height;
        $this->points = $points;
        $this->totalFrames = $totalFrames;
        return $this;
    }
    public function getWidth_0() {
        return $this->width;
    }
    public function setWidth_1($width) {
        $this->width = $width;
    }
    public function getHeight_0() {
        return $this->height;
    }
    public function setHeight_1($height) {
        $this->height = $height;
    }
    public function getPoints_0() {
        return $this->points;
    }
    public function setPoints_1($points) {
        $this->points = $points;
    }
    public function getTotalFrames_0() {
        return $this->totalFrames;
    }
    public function setTotalFrames_1($totalFrames) {
        $this->totalFrames = $totalFrames;
    }
}

\org\allbinary\vector\VectorInfo::jclinit();

