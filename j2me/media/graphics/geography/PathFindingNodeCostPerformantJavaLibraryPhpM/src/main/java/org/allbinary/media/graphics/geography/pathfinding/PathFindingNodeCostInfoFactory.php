<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class PathFindingNodeCostInfoFactory extends \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoFactoryBase {
    public static $jci_PathFindingNodeCostInfoFactory = false;

    public static function jclinit() {
        if (self::$jci_PathFindingNodeCostInfoFactory) {
            return;
        }
        self::$jci_PathFindingNodeCostInfoFactory = true;
    }

    public function initFields_PathFindingNodeCostInfoFactory() {
        return $this;
    }
    public function jinit_PathFindingNodeCostInfoFactory_1($max) {
        $this->jinit_PathFindingNodeCostInfoFactoryBase_0();
        $this->initFields_PathFindingNodeCostInfoFactory();
        return $this;
    }
    public function create_5($geographicMapInterface, $goingToGeographicMapCellPosition, $geographicMapCellPosition, $costFromStart, $costToEnd) {
    }
    public function getTotalCost_3($geographicMapInterface, $comingFromGeographicMapCellPosition, $geographicMapCellPosition) {
        $geographicMapCellType = $geographicMapInterface->getCellTypeAt_1($comingFromGeographicMapCellPosition);
        $geographicMapCellType2 = $geographicMapInterface->getCellTypeAt_1($geographicMapCellPosition);
        $raceTrackGeographicMapCellType = $geographicMapCellType;
        $raceTrackGeographicMapCellType2 = $geographicMapCellType2;
        return \JR::ladd($raceTrackGeographicMapCellType->getTravelCost_0(), $raceTrackGeographicMapCellType2->getTravelCost_0());
    }
}

\org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoFactory::jclinit();

