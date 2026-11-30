<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class AdvancedRTSGameLayerPositionFinder extends \java\lang\Object_ implements \org\allbinary\game\input\LayerPositionFinderInterface {
    public static $jci_AdvancedRTSGameLayerPositionFinder = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AdvancedRTSGameLayerPositionFinder) {
            return;
        }
        self::$jci_AdvancedRTSGameLayerPositionFinder = true;
        self::$instance = (new \org\allbinary\game\input\form\AdvancedRTSGameLayerPositionFinder())->jinit_AdvancedRTSGameLayerPositionFinder_0();
    }

    public function initFields_AdvancedRTSGameLayerPositionFinder() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AdvancedRTSGameLayerPositionFinder_0() {
        $this->jinit_Object_0();
        $this->initFields_AdvancedRTSGameLayerPositionFinder();
        return $this;
    }
    public function getLayerInterface_1($geographicMapCellPosition) {
        $layerInterface = \org\allbinary\media\graphics\geography\map\drop\DropCellPositionHistory::getInstance_0()->getLayerInterface_1($geographicMapCellPosition);
        if ((\JR::same($layerInterface, \org\allbinary\layer\AllBinaryLayer::$NULL_ALLBINARY_LAYER))) {
            $layerInterface = \org\allbinary\game\layer\waypoint\WaypointCellPositionHistory::getInstance_0()->getLayerInterface_1($geographicMapCellPosition);
        }
        return $layerInterface;
    }
}

\org\allbinary\game\input\form\AdvancedRTSGameLayerPositionFinder::jclinit();

