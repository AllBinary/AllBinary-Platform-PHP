<?php
// Generated Code Do Not Modify
namespace org\allbinary\math;

class LayerDistanceUtil extends \java\lang\Object_ {
    public $mathUtil = null;
    public static $jci_LayerDistanceUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LayerDistanceUtil) {
            return;
        }
        self::$jci_LayerDistanceUtil = true;
        self::$instance = (new \org\allbinary\math\LayerDistanceUtil())->jinit_LayerDistanceUtil_0();
    }

    public function initFields_LayerDistanceUtil() {
        $this->mathUtil = \org\allbinary\logic\math\MathUtil::getInstance_0();
        return $this;
    }

    public function jinit_LayerDistanceUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_LayerDistanceUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getDistance_2($layerInterface, $layerInterface2) {
        $dx = \JR::i32((\JR::i32($layerInterface->getXP_0() + $layerInterface->getHalfWidth_0())) - (\JR::i32($layerInterface2->getXP_0() + $layerInterface2->getHalfWidth_0())));
        $dy = \JR::i32((\JR::i32($layerInterface->getYP_0() + $layerInterface->getHalfHeight_0())) - (\JR::i32($layerInterface2->getYP_0() + $layerInterface2->getHalfHeight_0())));
        return $this->mathUtil->sqrt_1(\JR::i32((\JR::i32($dx * $dx)) + (\JR::i32($dy * $dy))));
    }
    public function getDistance3D_2($layerInterface, $layerInterface2) {
        $dx = \JR::i32((\JR::i32($layerInterface->getXP_0() + $layerInterface->getHalfWidth_0())) - (\JR::i32($layerInterface2->getXP_0() + $layerInterface2->getHalfWidth_0())));
        $dy = \JR::i32((\JR::i32($layerInterface->getYP_0() + $layerInterface->getHalfHeight_0())) - (\JR::i32($layerInterface2->getYP_0() + $layerInterface2->getHalfHeight_0())));
        $dz = \JR::i32((\JR::i32($layerInterface->getZP_0() + $layerInterface->getHalfDepth_0())) - (\JR::i32($layerInterface2->getZP_0() + $layerInterface2->getHalfDepth_0())));
        return $this->mathUtil->sqrt_1(\JR::i32(\JR::i32((\JR::i32($dx * $dx)) + (\JR::i32($dy * $dy))) + (\JR::i32($dz * $dz))));
    }
    public function getDistanceAt_2($layerInterface, $point) {
        $dx = \JR::i32($layerInterface->getXP_0() - $point->getX_0());
        $dy = \JR::i32($layerInterface->getYP_0() - $point->getY_0());
        return $this->mathUtil->sqrt_1(\JR::i32((\JR::i32($dx * $dx)) + (\JR::i32($dy * $dy))));
    }
}

\org\allbinary\math\LayerDistanceUtil::jclinit();

