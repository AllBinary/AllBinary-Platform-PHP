<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class RaceTrackRoadsGeographicMapCellHistoryFactory extends \java\lang\Object_ {
    public static $jci_RaceTrackRoadsGeographicMapCellHistoryFactory = false;
    public static $geographicMapCellHistory = null;

    public static function jclinit() {
        if (self::$jci_RaceTrackRoadsGeographicMapCellHistoryFactory) {
            return;
        }
        self::$jci_RaceTrackRoadsGeographicMapCellHistoryFactory = true;
        self::$geographicMapCellHistory = (new \org\allbinary\media\graphics\geography\map\GeographicMapCellHistory())->jinit_GeographicMapCellHistory_0();
    }

    public function initFields_RaceTrackRoadsGeographicMapCellHistoryFactory() {
        return $this;
    }
    public function jinit_RaceTrackRoadsGeographicMapCellHistoryFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RaceTrackRoadsGeographicMapCellHistoryFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$geographicMapCellHistory;
    }
}

\org\allbinary\media\graphics\geography\map\racetrack\RaceTrackRoadsGeographicMapCellHistoryFactory::jclinit();

