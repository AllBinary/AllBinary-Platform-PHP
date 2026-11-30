<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class PathFindingNodeCost extends \org\allbinary\media\graphics\geography\pathfinding\PathFindingNode implements \java\lang\Comparable {
    public $commonSeps = null;
    public $pathFindingNodeCostInfoP = null;
    public static $jci_PathFindingNodeCost = false;
    public static $NULL_PATH_FINDING_NODE_COST_ARRAY_ARRAY = null;

    public static function jclinit() {
        if (self::$jci_PathFindingNodeCost) {
            return;
        }
        self::$jci_PathFindingNodeCost = true;
        self::$NULL_PATH_FINDING_NODE_COST_ARRAY_ARRAY = \JR::newArray2(0, 0, null);
    }

    public function initFields_PathFindingNodeCost() {
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        return $this;
    }
    public function jinit_PathFindingNodeCost_3($parent, $geographicMapCellPosition, $pathFindingNodeCostInfo) {
        $this->jinit_PathFindingNode_2($parent, $geographicMapCellPosition);
        $this->initFields_PathFindingNodeCost();
        $this->pathFindingNodeCostInfoP = $pathFindingNodeCostInfo;
        if (($this->geographicMapCellPosition === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No GeographicMapCellPosition'));
        }
        if (($this->getPathFindingNodeCostInfo_0() === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No PathFindingNodeCostInfo'));
        }
        return $this;
    }
    public function getPathFindingNodeCostInfo_0() {
        return $this->pathFindingNodeCostInfoP;
    }
    public function setPathFindingNodeCostInfo_1($pathFindingNodeCostInfo) {
        $this->pathFindingNodeCostInfoP = $pathFindingNodeCostInfo;
    }
    public function compareTo_1($pathFindingNodeCost) {
        return $this->pathFindingNodeCostInfoP->compareTo_1($pathFindingNodeCost->pathFindingNodeCostInfoP);
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\JR::getClass($this)->getName_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->COLON_SEP);
        $stringBuffer->append_1($this->getPathFindingNodeCostInfo_0()->toString_0());
        $stringBuffer->append_1(' Path: ');
        $stringBuffer->append_1(\JV::toString_0($this->geographicMapCellPosition));
        $pathFindingNode = $this->parent;
        while (($pathFindingNode !== null)) {
            $stringBuffer->append_1(\JV::toString_0($pathFindingNode->geographicMapCellPosition));
            $stringBuffer->append_1($this->commonSeps->SPACE);
            $pathFindingNode = $pathFindingNode->parent;
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCost::jclinit();

