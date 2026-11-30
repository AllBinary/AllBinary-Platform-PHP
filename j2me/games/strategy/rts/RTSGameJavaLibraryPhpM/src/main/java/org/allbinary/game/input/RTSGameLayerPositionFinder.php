<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class RTSGameLayerPositionFinder extends \java\lang\Object_ implements \org\allbinary\game\input\LayerPositionFinderInterface {
    public static $jci_RTSGameLayerPositionFinder = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RTSGameLayerPositionFinder) {
            return;
        }
        self::$jci_RTSGameLayerPositionFinder = true;
        self::$instance = (new \org\allbinary\game\input\RTSGameLayerPositionFinder())->jinit_RTSGameLayerPositionFinder_0();
    }

    public function initFields_RTSGameLayerPositionFinder() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_RTSGameLayerPositionFinder_0() {
        $this->jinit_Object_0();
        $this->initFields_RTSGameLayerPositionFinder();
        return $this;
    }
    public function getLayerInterface_1($geographicMapCellPosition) {
        return \org\allbinary\media\graphics\geography\map\drop\DropCellPositionHistory::getInstance_0()->getLayerInterface_1($geographicMapCellPosition);
    }
}

\org\allbinary\game\input\RTSGameLayerPositionFinder::jclinit();

