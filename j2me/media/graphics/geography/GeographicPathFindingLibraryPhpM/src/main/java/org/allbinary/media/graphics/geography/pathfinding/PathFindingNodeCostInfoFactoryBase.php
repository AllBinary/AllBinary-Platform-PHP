<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class PathFindingNodeCostInfoFactoryBase extends \java\lang\Object_ implements \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoFactoryBaseInterface {
    public static $jci_PathFindingNodeCostInfoFactoryBase = false;
    public static $NULL_PATH_FINDING_NODE_COST_INFO_FACTORY_BASE = null;

    public static function jclinit() {
        if (self::$jci_PathFindingNodeCostInfoFactoryBase) {
            return;
        }
        self::$jci_PathFindingNodeCostInfoFactoryBase = true;
        self::$NULL_PATH_FINDING_NODE_COST_INFO_FACTORY_BASE = (new \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoFactoryBase())->jinit_PathFindingNodeCostInfoFactoryBase_0();
    }

    public function initFields_PathFindingNodeCostInfoFactoryBase() {
        return $this;
    }

    public function jinit_PathFindingNodeCostInfoFactoryBase_0() {
        $this->jinit_Object_0();
        $this->initFields_PathFindingNodeCostInfoFactoryBase();
        return $this;
    }
    public function create_5($geographicMapInterface, $comingFromGeographicMapCellPosition, $geographicMapCellPosition, $costFromStart, $costToEnd) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getTotalCost_3($geographicMapInterface, $comingFromGeographicMapCellPosition, $geographicMapCellPosition) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoFactoryBase::jclinit();

