<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class BasicGeographicMapFactory extends \java\lang\Object_ {
    public static $jci_BasicGeographicMapFactory = false;

    public static function jclinit() {
        if (self::$jci_BasicGeographicMapFactory) {
            return;
        }
        self::$jci_BasicGeographicMapFactory = true;
    }

    public function initFields_BasicGeographicMapFactory() {
        return $this;
    }

    public function jinit_BasicGeographicMapFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicGeographicMapFactory();
        return $this;
    }
    public function getInstance_5($raceTrackInfo, $raceTrackData, $tiledLayerFactoryInterface, $geographicMapCellPositionFactoryInterface, $geographicMapCellTypeFactory) {
        return (new \org\allbinary\media\graphics\geography\map\BasicGeographicMap())->jinit_BasicGeographicMap_9(\org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(\JR::i32(\JR::i32(\JV::intValue_0($raceTrackInfo->getId_0()) + 100) + 1)), $raceTrackInfo->getName_0(), $raceTrackData->getCellTypeIdToGeographicMapCellTypeArray_0(), $tiledLayerFactoryInterface->getMiniInstance_1($raceTrackData), \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->CLEAR_COLOR, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->CLEAR_COLOR, $geographicMapCellPositionFactoryInterface, (new \org\allbinary\media\graphics\geography\map\GeographicMapCellPositionBaseFactory())->jinit_GeographicMapCellPositionBaseFactory_0(), $geographicMapCellTypeFactory);
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\BasicGeographicMapFactory::jclinit();

