<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\media\graphics\geography\map\racetrack;

class PathFindingInfoFactory extends \org\allbinary\media\graphics\geography\map\racetrack\BasePathFindingInfoFactory {
    public static $jci_PathFindingInfoFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PathFindingInfoFactory) {
            return;
        }
        self::$jci_PathFindingInfoFactory = true;
        self::$instance = (new \org\allbinary\game\media\graphics\geography\map\racetrack\PathFindingInfoFactory())->jinit_PathFindingInfoFactory_0();
    }

    public function initFields_PathFindingInfoFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_PathFindingInfoFactory_0() {
        $this->jinit_BasePathFindingInfoFactory_0();
        $this->initFields_PathFindingInfoFactory();
        return $this;
    }
    public function getInstancePathFindingInfo_2($geographicMapInterface, $graphArray) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        \org\allbinary\logic\communication\log\PreLogUtil::put_3($commonStrings->START, $this, $commonStrings->GET_INSTANCE);
        $pathFindingInfo = (new \org\allbinary\media\graphics\geography\pathfinding\PathFindingInfo())->jinit_PathFindingInfo_3((new \org\allbinary\media\graphics\geography\pathfinding\PathFindingNodeCostInfoFactoryBase())->jinit_PathFindingNodeCostInfoFactoryBase_0(), (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1), (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1));
        \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackRoadsGeographicMapCellHistoryFactory::getInstance_0()->init_0();
        $this->init_3($geographicMapInterface, $pathFindingInfo, $graphArray);
        return $pathFindingInfo;
    }
}

\org\allbinary\game\media\graphics\geography\map\racetrack\PathFindingInfoFactory::jclinit();

