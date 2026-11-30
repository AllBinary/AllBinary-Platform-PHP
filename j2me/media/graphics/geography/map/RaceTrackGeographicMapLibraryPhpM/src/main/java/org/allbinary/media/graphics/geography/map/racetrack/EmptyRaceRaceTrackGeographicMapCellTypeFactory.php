<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class EmptyRaceRaceTrackGeographicMapCellTypeFactory extends \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellTypeFactory {
    public static $jci_EmptyRaceRaceTrackGeographicMapCellTypeFactory = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_EmptyRaceRaceTrackGeographicMapCellTypeFactory) {
            return;
        }
        self::$jci_EmptyRaceRaceTrackGeographicMapCellTypeFactory = true;
        self::$instanceC = (new \org\allbinary\media\graphics\geography\map\racetrack\EmptyRaceRaceTrackGeographicMapCellTypeFactory())->jinit_EmptyRaceRaceTrackGeographicMapCellTypeFactory_0();
    }

    public function initFields_EmptyRaceRaceTrackGeographicMapCellTypeFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function jinit_EmptyRaceRaceTrackGeographicMapCellTypeFactory_0() {
        $this->jinit_RaceTrackGeographicMapCellTypeFactory_0();
        $this->initFields_EmptyRaceRaceTrackGeographicMapCellTypeFactory();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->EMPTY_CELL_TYPE = (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4($commonStrings->EMPTY, 0, \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoData::getInstance_0()->MAX_NODE_COST, 1);
        $this->EASY_CELL_TYPE = (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4('Easy', 19, 1, 0);
        $this->FINISH_LINE_ROAD_CELL_TYPE = $this->DEFAULT_FINISH_LINE_ROAD_CELL_TYPE;
        return $this;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\EmptyRaceRaceTrackGeographicMapCellTypeFactory::jclinit();

