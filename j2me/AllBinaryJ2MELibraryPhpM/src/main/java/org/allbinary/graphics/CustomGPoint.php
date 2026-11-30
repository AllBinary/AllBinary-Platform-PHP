<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class CustomGPoint extends \org\allbinary\graphics\GPoint {
    public $cx = 0;
    public $cy = 0;
    public $cz = 0;
    public static $jci_CustomGPoint = false;
    public static $NULL_CUSTOM_POINT = null;

    public static function jclinit() {
        if (self::$jci_CustomGPoint) {
            return;
        }
        self::$jci_CustomGPoint = true;
        self::$NULL_CUSTOM_POINT = (new \org\allbinary\graphics\CustomGPoint())->jinit_CustomGPoint_3(0, 0, 0);
    }

    public function initFields_CustomGPoint() {
        return $this;
    }
    public static function getInstance_1($point) {
        return (new \org\allbinary\graphics\CustomGPoint())->jinit_CustomGPoint_3($point->getX_0(), $point->getY_0(), $point->getZ_0());
    }
    public static function getInstance3_2($x, $y) {
        return (new \org\allbinary\graphics\CustomGPoint())->jinit_CustomGPoint_3($x, $y, 3);
    }
    public function jinit_CustomGPoint_3($x, $y, $z) {
        $this->jinit_GPoint_3($x, $y, $z);
        $this->initFields_CustomGPoint();
        return $this;
    }
    public function setX_1($x) {
        $this->cx = $x;
    }
    public function getX_0() {
        return $this->cx;
    }
    public function setY_1($y) {
        $this->cy = $y;
    }
    public function getY_0() {
        return $this->cy;
    }
    public function setZ_1($z) {
        $this->cz = $z;
    }
    public function getZ_0() {
        return $this->cz;
    }
}

\org\allbinary\graphics\CustomGPoint::jclinit();

