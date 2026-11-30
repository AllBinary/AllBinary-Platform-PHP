<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class NormalRaceTrackGeographicMapCellTypeFactory extends \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellTypeFactory {
    public static $jci_NormalRaceTrackGeographicMapCellTypeFactory = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_NormalRaceTrackGeographicMapCellTypeFactory) {
            return;
        }
        self::$jci_NormalRaceTrackGeographicMapCellTypeFactory = true;
        self::$instanceC = (new \org\allbinary\media\graphics\geography\map\racetrack\NormalRaceTrackGeographicMapCellTypeFactory())->jinit_NormalRaceTrackGeographicMapCellTypeFactory_0();
    }

    public function initFields_NormalRaceTrackGeographicMapCellTypeFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function jinit_NormalRaceTrackGeographicMapCellTypeFactory_0() {
        $this->jinit_RaceTrackGeographicMapCellTypeFactory_0();
        $this->initFields_NormalRaceTrackGeographicMapCellTypeFactory();
        $this->EMPTY_CELL_TYPE = \org\allbinary\media\graphics\geography\map\racetrack\EmptyRaceRaceTrackGeographicMapCellTypeFactory::getInstance_0()->EMPTY_CELL_TYPE;
        $this->EASY_CELL_TYPE = $this->EMPTY_CELL_TYPE;
        $this->FINISH_LINE_ROAD_CELL_TYPE = $this->DEFAULT_FINISH_LINE_ROAD_CELL_TYPE;
        return $this;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\NormalRaceTrackGeographicMapCellTypeFactory::jclinit();

