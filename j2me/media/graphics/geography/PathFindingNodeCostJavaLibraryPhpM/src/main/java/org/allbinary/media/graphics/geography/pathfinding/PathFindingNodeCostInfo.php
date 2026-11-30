<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class PathFindingNodeCostInfo extends \java\lang\Object_ implements \java\lang\Comparable {
    public $pathFindingNodeCostInfoData = null;
    public $costFromStartP = 0;
    public $costToEndP = 0;
    public $totalCostP = 0;
    public static $jci_PathFindingNodeCostInfo = false;

    public static function jclinit() {
        if (self::$jci_PathFindingNodeCostInfo) {
            return;
        }
        self::$jci_PathFindingNodeCostInfo = true;
    }

    public function initFields_PathFindingNodeCostInfo() {
        $this->pathFindingNodeCostInfoData = \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoData::getInstance_0();
        return $this;
    }
    public function jinit_PathFindingNodeCostInfo_2($costFromStart, $costToGoal) {
        $this->jinit_Object_0();
        $this->initFields_PathFindingNodeCostInfo();
        $this->costFromStartP = $costFromStart;
        $this->costToEndP = $costToGoal;
        $this->setCalculatedTotalCost_0();
        return $this;
    }
    public function setCostToEnd_1($costToEnd) {
        $this->costToEndP = $costToEnd;
    }
    public function setTotalCost_1($totalCost) {
        $this->totalCostP = $totalCost;
    }
    public function setCalculatedTotalCost_0() {
        $this->totalCostP = \JR::ladd($this->costFromStartP, $this->costToEndP);
        if (($this->totalCostP > $this->pathFindingNodeCostInfoData->MAX_NODE_COST)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Max Cost Exceeded'));
        }
    }
    public function setCostFromStart_1($cost) {
        $this->costFromStartP = $cost;
    }
    public function addCostFromStart_1($cost) {
        $this->costFromStartP = \JR::ladd($this->costFromStartP, $cost);
    }
    public function compareTo_1($pathFindingNodeCostInfo) {
        if (($this->totalCostP < $pathFindingNodeCostInfo->totalCostP)) {
            return -1;
        } else if (($this->totalCostP > $pathFindingNodeCostInfo->totalCostP)) {
            return 1;
        }
        return 0;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\JR::getClass($this)->getName_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->COLON_SEP);
        $stringBuffer->append_1('CostFromStart: ');
        $stringBuffer->appendlong_1($this->costFromStartP);
        $stringBuffer->append_1(' CostToEnd: ');
        $stringBuffer->appendlong_1($this->costToEndP);
        $stringBuffer->append_1(' TotalCost: ');
        $stringBuffer->appendlong_1($this->totalCostP);
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfo::jclinit();

