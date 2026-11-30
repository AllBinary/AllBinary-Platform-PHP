<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class RaceTrackGeographicMapCellTypes extends \java\lang\Object_ {
    public $BOTTOM_LEFT_TURN_ROAD_CELL_TYPE = null;
    public $BOTTOM_RIGHT_TURN_ROAD_CELL_TYPE = null;
    public $TOP_LEFT_TURN_ROAD_CELL_TYPE = null;
    public $TOP_RIGHT_TURN_ROAD_CELL_TYPE = null;
    public $HORIZONTAL_STRAIGHT_ROAD_CELL_TYPE = null;
    public $VERTICAL_STRAIGHT_ROAD_CELL_TYPE = null;
    public $START_LINE_ROAD_CELL_TYPE = null;
    public $DEFAULT_FINISH_LINE_ROAD_CELL_TYPE = null;
    public static $jci_RaceTrackGeographicMapCellTypes = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RaceTrackGeographicMapCellTypes) {
            return;
        }
        self::$jci_RaceTrackGeographicMapCellTypes = true;
        self::$instance = (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellTypes())->jinit_RaceTrackGeographicMapCellTypes_0();
    }

    public function initFields_RaceTrackGeographicMapCellTypes() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_RaceTrackGeographicMapCellTypes_0() {
        $this->jinit_Object_0();
        $this->initFields_RaceTrackGeographicMapCellTypes();
        $this->BOTTOM_LEFT_TURN_ROAD_CELL_TYPE = (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4('Bottom Left Turn', 1, 1, 0);
        $this->BOTTOM_RIGHT_TURN_ROAD_CELL_TYPE = (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4('Bottom Right Turn', 2, 1, 0);
        $this->TOP_LEFT_TURN_ROAD_CELL_TYPE = (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4('Top Left Turn', 3, 1, 0);
        $this->TOP_RIGHT_TURN_ROAD_CELL_TYPE = (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4('Top Right Turne', 4, 1, 0);
        $this->HORIZONTAL_STRAIGHT_ROAD_CELL_TYPE = (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4('Horizontal Straight', 5, 1, 0);
        $this->VERTICAL_STRAIGHT_ROAD_CELL_TYPE = (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4('Vertical Straight', 6, 1, 0);
        $this->START_LINE_ROAD_CELL_TYPE = (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4('Start Line', 7, 1, 0);
        $this->DEFAULT_FINISH_LINE_ROAD_CELL_TYPE = (new \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType())->jinit_RaceTrackGeographicMapCellType_4('Finish Line', 8, 1, 0);
        return $this;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellTypes::jclinit();

