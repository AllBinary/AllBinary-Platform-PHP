<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class PathFindingInfo extends \java\lang\Object_ implements \org\allbinary\media\graphics\geography\pathfinding\PathFindingInfoInterface {
    public $pathFinder = null;
    public $startPathFindingNodeList = null;
    public $endPathFindingNodeList = null;
    public $pathFindingNodeCostInfoFactoryInterface = null;
    public static $jci_PathFindingInfo = false;
    public static $NULL_PATH_FINDING_INFO = null;

    public static function jclinit() {
        if (self::$jci_PathFindingInfo) {
            return;
        }
        self::$jci_PathFindingInfo = true;
        self::$NULL_PATH_FINDING_INFO = (new \org\allbinary\media\graphics\geography\pathfinding\PathFindingInfo())->jinit_PathFindingInfo_3(\org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoFactoryBase::$NULL_PATH_FINDING_NODE_COST_INFO_FACTORY_BASE, \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0(), \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0());
    }

    public function initFields_PathFindingInfo() {
        $this->pathFinder = \org\allbinary\media\graphics\geography\pathfinding\GeographicPathFinderBase::$NULL_GEOGRAPHIC_PATH_FINDER_BASE;
        return $this;
    }
    public function jinit_PathFindingInfo_3($pathFindingNodeCostInfoFactoryInterface, $startPathFindingNodeList, $endPathFindingNodeList) {
        $this->jinit_Object_0();
        $this->initFields_PathFindingInfo();
        $this->pathFindingNodeCostInfoFactoryInterface = $pathFindingNodeCostInfoFactoryInterface;
        $this->startPathFindingNodeList = $startPathFindingNodeList;
        $this->endPathFindingNodeList = $endPathFindingNodeList;
        return $this;
    }
    public function getStartPathFindingNodeList_0() {
        return $this->startPathFindingNodeList;
    }
    public function getEndPathFindingNodeList_0() {
        return $this->endPathFindingNodeList;
    }
    public function getPathFinder_0() {
        return $this->pathFinder;
    }
    public function addStartPathFindingNode_1($startPathFindingNode) {
        $this->startPathFindingNodeList->add_1($startPathFindingNode);
    }
    public function addEndPathFindingNode_1($endPathFindingNode) {
        $this->endPathFindingNodeList->add_1($endPathFindingNode);
    }
    public function setPathFinder_1($pathFinder) {
        $this->pathFinder = $pathFinder;
    }
    public function getPathFindingNodeCostInfoFactoryInterface_0() {
        return $this->pathFindingNodeCostInfoFactoryInterface;
    }
}

\org\allbinary\media\graphics\geography\pathfinding\PathFindingInfo::jclinit();

