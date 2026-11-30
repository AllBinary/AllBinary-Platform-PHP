<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class TiledLayerFactory extends \java\lang\Object_ {
    public static $jci_TiledLayerFactory = false;

    public static function jclinit() {
        if (self::$jci_TiledLayerFactory) {
            return;
        }
        self::$jci_TiledLayerFactory = true;
    }

    public function initFields_TiledLayerFactory() {
        return $this;
    }

    public function jinit_TiledLayerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TiledLayerFactory();
        return $this;
    }
    public function getInstance_1($raceTrackData) {
        $mapArray = $raceTrackData->getMapArray_0();
        return (new \javax\microedition\lcdui\game\TiledLayer())->jinit_TiledLayer_5(\count($mapArray[0]), \count($mapArray), $raceTrackData->getTileSetImage_0(), $raceTrackData->getCellWidth_0(), $raceTrackData->getCellHeight_0());
    }
    public function getMiniInstance_1($raceTrackData) {
        $mapArray = $raceTrackData->getMapArray_0();
        return (new \javax\microedition\lcdui\game\TiledLayer())->jinit_TiledLayer_5(\count($mapArray[0]), \count($mapArray), $raceTrackData->getMiniTileSetImage_0(), $raceTrackData->getMiniCellWidth_0(), $raceTrackData->getMiniCellHeight_0());
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\TiledLayerFactory::jclinit();

