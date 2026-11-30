<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class RaceTrackGeographicMapCellType extends \org\allbinary\media\graphics\geography\map\GeographicMapCellType {
    public $name = null;
    public $travelCost = 0;
    public static $jci_RaceTrackGeographicMapCellType = false;

    public static function jclinit() {
        if (self::$jci_RaceTrackGeographicMapCellType) {
            return;
        }
        self::$jci_RaceTrackGeographicMapCellType = true;
    }

    public function initFields_RaceTrackGeographicMapCellType() {
        return $this;
    }
    public function jinit_RaceTrackGeographicMapCellType_4($name, $type, $travelCost, $reset) {
        $this->jinit_GeographicMapCellType_2($type, $reset);
        $this->initFields_RaceTrackGeographicMapCellType();
        $this->name = $name;
        $this->travelCost = $travelCost;
        return $this;
    }
    public function getTravelCost_0() {
        return $this->travelCost;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\RaceTrackGeographicMapCellType::jclinit();

