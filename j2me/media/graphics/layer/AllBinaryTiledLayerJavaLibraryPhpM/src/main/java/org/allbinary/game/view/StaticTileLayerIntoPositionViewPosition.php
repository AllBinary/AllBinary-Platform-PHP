<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\view;

class StaticTileLayerIntoPositionViewPosition extends \org\allbinary\view\ViewPosition {
    public static $jci_StaticTileLayerIntoPositionViewPosition = false;
    public static $tiledLayer = null;
    public static $layer = null;

    public static function jclinit() {
        if (self::$jci_StaticTileLayerIntoPositionViewPosition) {
            return;
        }
        self::$jci_StaticTileLayerIntoPositionViewPosition = true;
        self::$tiledLayer = \org\allbinary\layer\NullLayer::getInstance_0();
        self::$layer = \org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER;
    }

    public function initFields_StaticTileLayerIntoPositionViewPosition() {
        return $this;
    }
    public function jinit_StaticTileLayerIntoPositionViewPosition_0() {
        $this->jinit_ViewPosition_3(0, 0, 0);
        $this->initFields_StaticTileLayerIntoPositionViewPosition();
        return $this;
    }
    public function getX_0() {
        return \JR::arith('MINUS', parent::getX_0(), self::$tiledLayer->getXP_0());
    }
    public function getY_0() {
        return \JR::arith('MINUS', parent::getY_0(), self::$tiledLayer->getYP_0());
    }
    public function getZ_0() {
        return \JR::arith('MINUS', parent::getZ_0(), self::$tiledLayer->getZP_0());
    }
    public static function setTiledLayer_1($tiledLayer) {
        self::$tiledLayer = $tiledLayer;
    }
}

\org\allbinary\game\view\StaticTileLayerIntoPositionViewPosition::jclinit();

