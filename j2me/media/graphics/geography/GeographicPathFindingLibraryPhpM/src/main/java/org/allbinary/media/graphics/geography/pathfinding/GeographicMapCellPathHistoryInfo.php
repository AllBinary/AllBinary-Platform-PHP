<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class GeographicMapCellPathHistoryInfo extends \java\lang\Object_ {
    public $previousGeographicMapCellPosition = null;
    public $previousOnPathGeographicMapCellPosition = null;
    public $nextUnvisitedOnPathGeographicMapCellPosition = null;
    public $nextOnPathGeographicMapCellPosition = null;
    public $nextChosenOnPathGeographicMapCellPosition = null;
    public static $jci_GeographicMapCellPathHistoryInfo = false;

    public static function jclinit() {
        if (self::$jci_GeographicMapCellPathHistoryInfo) {
            return;
        }
        self::$jci_GeographicMapCellPathHistoryInfo = true;
    }

    public function initFields_GeographicMapCellPathHistoryInfo() {
        $this->previousGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        $this->previousOnPathGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        $this->nextUnvisitedOnPathGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        $this->nextOnPathGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        $this->nextChosenOnPathGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        return $this;
    }

    public function jinit_GeographicMapCellPathHistoryInfo_0() {
        $this->jinit_Object_0();
        $this->initFields_GeographicMapCellPathHistoryInfo();
        return $this;
    }
    public function getPreviousGeographicMapCellPosition_0() {
        return $this->previousGeographicMapCellPosition;
    }
    public function setPreviousGeographicMapCellPosition_1($previousGeographicMapCellPosition) {
        $this->previousGeographicMapCellPosition = $previousGeographicMapCellPosition;
    }
    public function getPreviousOnPathGeographicMapCellPosition_0() {
        return $this->previousOnPathGeographicMapCellPosition;
    }
    public function setPreviousOnPathGeographicMapCellPosition_1($previousOnPathGeographicMapCellPosition) {
        $this->previousOnPathGeographicMapCellPosition = $previousOnPathGeographicMapCellPosition;
    }
    public function getNextUnvisitedOnPathGeographicMapCellPosition_0() {
        return $this->nextUnvisitedOnPathGeographicMapCellPosition;
    }
    public function setNextUnvisitedOnPathGeographicMapCellPosition_1($nextUnvisitedOnPathGeographicMapCellPosition) {
        $this->nextUnvisitedOnPathGeographicMapCellPosition = $nextUnvisitedOnPathGeographicMapCellPosition;
    }
    public function getNextOnPathGeographicMapCellPosition_0() {
        return $this->nextOnPathGeographicMapCellPosition;
    }
    public function setNextOnPathGeographicMapCellPosition_1($nextOnPathGeographicMapCellPosition) {
        $this->nextOnPathGeographicMapCellPosition = $nextOnPathGeographicMapCellPosition;
    }
    public function getNextChosenOnPathGeographicMapCellPosition_0() {
        return $this->nextChosenOnPathGeographicMapCellPosition;
    }
    public function setNextChosenOnPathGeographicMapCellPosition_1($nextChosenOnPathGeographicMapCellPosition) {
        $this->nextChosenOnPathGeographicMapCellPosition = $nextChosenOnPathGeographicMapCellPosition;
    }
}

\org\allbinary\media\graphics\geography\pathfinding\GeographicMapCellPathHistoryInfo::jclinit();

