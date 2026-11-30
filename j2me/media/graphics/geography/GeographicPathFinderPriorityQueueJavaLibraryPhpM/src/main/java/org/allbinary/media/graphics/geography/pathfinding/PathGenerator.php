<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\pathfinding;

class PathGenerator extends \java\lang\Object_ implements \org\allbinary\media\graphics\geography\pathfinding\PathGeneratorInterface {
    public static $jci_PathGenerator = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_PathGenerator) {
            return;
        }
        self::$jci_PathGenerator = true;
        self::$SINGLETON = (new \org\allbinary\media\graphics\geography\pathfinding\PathGenerator())->jinit_PathGenerator_0();
    }

    public function initFields_PathGenerator() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_PathGenerator_0() {
        $this->jinit_Object_0();
        $this->initFields_PathGenerator();
        return $this;
    }
    public function init_2($geographicMapInterface, $totalPaths) {
    }
    public function getInstanceNoCache_3($geographicMapInterface, $pathFindingInfo, $totalPaths) {
        $geographicMapCellPositionBasicArrayList = $this->create_3($geographicMapInterface, $pathFindingInfo, $totalPaths);
        return $geographicMapCellPositionBasicArrayList;
    }
    public function createList_4($geographicMapInterface, $geographicMapCellHistory, $pathFindingInfo, $totalPaths) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function create_3($geographicMapInterface, $pathFindingInfo, $totalPaths) {
        $startPathFindingNodeList = $pathFindingInfo->getStartPathFindingNodeList_0();
        $endPathFindingNodeList = $pathFindingInfo->getEndPathFindingNodeList_0();
        $geographicPathFinderInterface = $pathFindingInfo->getPathFinder_0();
        $geographicMapCellPositionBasicArrayList = $geographicPathFinderInterface->searchTotalPath_3($startPathFindingNodeList, $endPathFindingNodeList, $totalPaths);
        return $geographicMapCellPositionBasicArrayList;
    }
    public function createN_4($geographicMapInterface, $pathFindingInfo, $totalPaths, $multipassState) {
        $startPathFindingNodeList = $pathFindingInfo->getStartPathFindingNodeList_0();
        $endPathFindingNodeList = $pathFindingInfo->getEndPathFindingNodeList_0();
        $geographicPathFinderInterface = $pathFindingInfo->getPathFinder_0();
        $geographicMapCellPositionBasicArrayList = $geographicPathFinderInterface->searchTotalPathN_4($startPathFindingNodeList, $endPathFindingNodeList, $totalPaths, $multipassState);
        return $geographicMapCellPositionBasicArrayList;
    }
    public function isValid_2($pathList, $geographicMapCellHistory) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\media\graphics\geography\pathfinding\PathGenerator::jclinit();

