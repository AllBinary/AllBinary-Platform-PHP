<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class CloseLoopRaceTrackGeographicMapCellTypeFactory extends \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellTypeFactory {
    public static $jci_CloseLoopRaceTrackGeographicMapCellTypeFactory = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_CloseLoopRaceTrackGeographicMapCellTypeFactory) {
            return;
        }
        self::$jci_CloseLoopRaceTrackGeographicMapCellTypeFactory = true;
        self::$instanceC = (new \org\allbinary\media\graphics\geography\map\racetrack\CloseLoopRaceTrackGeographicMapCellTypeFactory())->jinit_CloseLoopRaceTrackGeographicMapCellTypeFactory_0();
    }

    public function initFields_CloseLoopRaceTrackGeographicMapCellTypeFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function jinit_CloseLoopRaceTrackGeographicMapCellTypeFactory_0() {
        $this->jinit_RaceTrackGeographicMapCellTypeFactory_0();
        $this->initFields_CloseLoopRaceTrackGeographicMapCellTypeFactory();
        $this->EMPTY_CELL_TYPE = \org\allbinary\media\graphics\geography\map\racetrack\EmptyRaceRaceTrackGeographicMapCellTypeFactory::getInstance_0()->EMPTY_CELL_TYPE;
        $this->EASY_CELL_TYPE = $this->EMPTY_CELL_TYPE;
        $this->FINISH_LINE_ROAD_CELL_TYPE = $this->START_LINE_ROAD_CELL_TYPE;
        return $this;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\CloseLoopRaceTrackGeographicMapCellTypeFactory::jclinit();

