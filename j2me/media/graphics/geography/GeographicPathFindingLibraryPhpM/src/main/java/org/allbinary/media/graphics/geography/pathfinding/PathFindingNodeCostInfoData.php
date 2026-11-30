<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class PathFindingNodeCostInfoData extends \java\lang\Object_ {
    public $MAX_TOTAL_COST = 0;
    public $MAX_NODE_COST = 0;
    public static $jci_PathFindingNodeCostInfoData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PathFindingNodeCostInfoData) {
            return;
        }
        self::$jci_PathFindingNodeCostInfoData = true;
        self::$instance = (new \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoData())->jinit_PathFindingNodeCostInfoData_0();
    }

    public function initFields_PathFindingNodeCostInfoData() {
        $this->MAX_TOTAL_COST = \java\lang\Integer::$MAX_VALUE;
        $this->MAX_NODE_COST = \JR::idiv(\java\lang\Integer::$MAX_VALUE, 10000);
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_PathFindingNodeCostInfoData_0() {
        $this->jinit_Object_0();
        $this->initFields_PathFindingNodeCostInfoData();
        return $this;
    }
}

\org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoData::jclinit();

