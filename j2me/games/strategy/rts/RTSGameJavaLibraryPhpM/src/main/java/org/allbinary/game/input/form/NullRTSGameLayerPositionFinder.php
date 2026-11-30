<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class NullRTSGameLayerPositionFinder extends \java\lang\Object_ implements \org\allbinary\game\input\LayerPositionFinderInterface {
    public static $jci_NullRTSGameLayerPositionFinder = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NullRTSGameLayerPositionFinder) {
            return;
        }
        self::$jci_NullRTSGameLayerPositionFinder = true;
        self::$instance = (new \org\allbinary\game\input\form\NullRTSGameLayerPositionFinder())->jinit_NullRTSGameLayerPositionFinder_0();
    }

    public function initFields_NullRTSGameLayerPositionFinder() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_NullRTSGameLayerPositionFinder_0() {
        $this->jinit_Object_0();
        $this->initFields_NullRTSGameLayerPositionFinder();
        return $this;
    }
    public function getLayerInterface_1($geographicMapCellPosition) {
        $layerInterface = \org\allbinary\media\graphics\geography\map\drop\DropCellPositionHistory::getInstance_0()->getLayerInterface_1($geographicMapCellPosition);
        return $layerInterface;
    }
}

\org\allbinary\game\input\form\NullRTSGameLayerPositionFinder::jclinit();

