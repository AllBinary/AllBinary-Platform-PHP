<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class AllBinaryTiledLayerFactory extends \java\lang\Object_ implements \org\allbinary\media\graphics\geography\map\racetrack\AllBinaryTiledLayerFactoryInterface {
    public static $jci_AllBinaryTiledLayerFactory = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryTiledLayerFactory) {
            return;
        }
        self::$jci_AllBinaryTiledLayerFactory = true;
    }

    public function initFields_AllBinaryTiledLayerFactory() {
        return $this;
    }

    public function jinit_AllBinaryTiledLayerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AllBinaryTiledLayerFactory();
        return $this;
    }
    public function getInstance_2($raceTrackInfo, $raceTrackData) {
        $allbinaryTiledLayer = null;
        $tiledLayer = (new \org\allbinary\media\graphics\geography\map\racetrack\TiledLayerFactory())->jinit_TiledLayerFactory_0()->getInstance_1($raceTrackData);
        $allbinaryTiledLayer = (new \org\allbinary\game\layer\AllBinaryJ2METiledLayer())->jinit_AllBinaryJ2METiledLayer_4($raceTrackData->getId_0(), $tiledLayer, $raceTrackData->getMapArray_0(), \JV::intValue_0(\org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->RED));
        $allbinaryTiledLayer->setCells_1($raceTrackData->getMapArray_0());
        return $allbinaryTiledLayer;
    }
    public function getMiniInstance_1($raceTrackData) {
        $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
        $tiledLayer = (new \org\allbinary\media\graphics\geography\map\racetrack\TiledLayerFactory())->jinit_TiledLayerFactory_0()->getMiniInstance_1($raceTrackData);
        $allbinaryTiledLayer = (new \org\allbinary\game\layer\AllBinaryJ2METiledLayer())->jinit_AllBinaryJ2METiledLayer_4($smallIntegerSingletonFactory->getAt_1(\JR::i32(\JR::i32(\JV::intValue_0($raceTrackData->getId_0()) + 100) + 1)), $tiledLayer, $raceTrackData->getMapArray_0(), \JV::intValue_0(\org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->RED));
        $allbinaryTiledLayer->setCells_1($raceTrackData->getMapArray_0());
        return $allbinaryTiledLayer;
    }
}

\org\allbinary\game\layer\AllBinaryTiledLayerFactory::jclinit();

