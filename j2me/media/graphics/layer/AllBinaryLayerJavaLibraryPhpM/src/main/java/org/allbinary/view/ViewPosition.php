<?php
// Generated Code Do Not Modify
namespace org\allbinary\view;

class ViewPosition extends \org\allbinary\view\ViewPositionBase {
    public $allbinaryLayer = null;
    public static $jci_ViewPosition = false;

    public static function jclinit() {
        if (self::$jci_ViewPosition) {
            return;
        }
        self::$jci_ViewPosition = true;
    }

    public function initFields_ViewPosition() {
        $this->allbinaryLayer = \org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER;
        return $this;
    }
    public static function getInstanceD_0() {
        return (new \org\allbinary\view\ViewPosition())->jinit_ViewPosition_3(0, 0, 0);
    }
    public function jinit_ViewPosition_3($x, $y, $z) {
        $this->jinit_ViewPositionBase_3($x, $y, $z);
        $this->initFields_ViewPosition();
        return $this;
    }
    public function getX_0() {
        return $this->allbinaryLayer->getXP_0();
    }
    public function getY_0() {
        return $this->allbinaryLayer->getYP_0();
    }
    public function getZ_0() {
        return $this->allbinaryLayer->getZP_0();
    }
    public function getX2_0() {
        return \JR::i32($this->getX_0() + $this->allbinaryLayer->getWidth_0());
    }
    public function getY2_0() {
        return \JR::i32($this->getY_0() + $this->allbinaryLayer->getHeight_0());
    }
    public function getZ2_0() {
        return \JR::i32((\JR::ladd($this->getZ_0(), $this->allbinaryLayer->getDepth_0())));
    }
    public function setAllbinaryLayer_1($allbinaryLayer) {
        $this->allbinaryLayer = $allbinaryLayer;
    }
}

\org\allbinary\view\ViewPosition::jclinit();

