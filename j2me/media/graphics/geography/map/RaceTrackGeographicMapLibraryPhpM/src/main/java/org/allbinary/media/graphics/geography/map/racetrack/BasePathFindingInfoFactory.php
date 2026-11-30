<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\racetrack;

class BasePathFindingInfoFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_BasePathFindingInfoFactory = false;

    public static function jclinit() {
        if (self::$jci_BasePathFindingInfoFactory) {
            return;
        }
        self::$jci_BasePathFindingInfoFactory = true;
    }

    public function initFields_BasePathFindingInfoFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_BasePathFindingInfoFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasePathFindingInfoFactory();
        return $this;
    }
    public function init_3($geographicMapInterface, $pathFindingInfo, $mapArray) {
        
        $geographicMapInterface->getGeographicMapCellPositionFactory_0()->visit_1((new \org\allbinary\media\graphics\geography\map\racetrack\BasePathFindingInfoFactory_RaceTrackGeographicMapCellPositionFactoryInitVisitor())->jinit_BasePathFindingInfoFactory_RaceTrackGeographicMapCellPositionFactoryInitVisitor_4($this, $geographicMapInterface, $pathFindingInfo, $mapArray));
    }
    public function addStartPathFindingNode_2($pathFindingInfo, $startGeographicMapCellPosition) {
        $pathFindingInfo->addStartPathFindingNode_1((new \org\allbinary\media\graphics\geography\pathfinding\PathFindingNode())->jinit_PathFindingNode_2(\org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT, $startGeographicMapCellPosition));
    }
    public function addEndPathFindingNode_2($pathFindingInfo, $endGeographicMapCellPosition) {
        $pathFindingInfo->addEndPathFindingNode_1((new \org\allbinary\media\graphics\geography\pathfinding\PathFindingNode())->jinit_PathFindingNode_2(\org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT, $endGeographicMapCellPosition));
    }
    public function getInstancePathFindingInfo_2($geographicMapInterface, $graphArray) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

class BasePathFindingInfoFactory_RaceTrackGeographicMapCellPositionFactoryInitVisitor extends \java\lang\Object_ implements \org\allbinary\media\graphics\geography\map\GeographicMapCellPositionFactoryInitVisitorInterface {
    public $startLineId = 0;
    public $finishLineId = 0;
    public $pathFindingInfoFactory = null;
    public $geographicMapInterface = null;
    public $pathFindingInfo = null;
    public $mapArray = null;
    public static $jci_BasePathFindingInfoFactory_RaceTrackGeographicMapCellPositionFactoryInitVisitor = false;

    public static function jclinit() {
        if (self::$jci_BasePathFindingInfoFactory_RaceTrackGeographicMapCellPositionFactoryInitVisitor) {
            return;
        }
        self::$jci_BasePathFindingInfoFactory_RaceTrackGeographicMapCellPositionFactoryInitVisitor = true;
    }

    public function initFields_BasePathFindingInfoFactory_RaceTrackGeographicMapCellPositionFactoryInitVisitor() {
        return $this;
    }
            public function jinit_BasePathFindingInfoFactory_RaceTrackGeographicMapCellPositionFactoryInitVisitor_4($pathFindingInfoFactory, $geographicMapInterface, $pathFindingInfo, $mapArray) {
                $this->jinit_Object_0();
                $this->initFields_BasePathFindingInfoFactory_RaceTrackGeographicMapCellPositionFactoryInitVisitor();
                $this->pathFindingInfoFactory = $pathFindingInfoFactory;
                $this->geographicMapInterface = $geographicMapInterface;
                $this->pathFindingInfo = $pathFindingInfo;
                $this->mapArray = $mapArray;
                $raceTrackGeographicMapCellTypeFactory = $geographicMapInterface->getGeographicMapCellTypeFactory_0();
                $this->startLineId = $raceTrackGeographicMapCellTypeFactory->getStartType_0();
                $this->finishLineId = $raceTrackGeographicMapCellTypeFactory->getEndType_0();
                return $this;
            }
            public function visit_2($tiledLayer, $cellPosition) {
                $row = $cellPosition->getRow_0();
                $column = $cellPosition->getColumn_0();
                try {
                    $cellTypeId = $this->mapArray[$row][$column];
                    $geographicCellType = $this->geographicMapInterface->getCellTypeFromMapCellTypeInt_1($cellTypeId);
                    if (($geographicCellType == $this->startLineId)) {
                        $this->pathFindingInfoFactory->addStartPathFindingNode_2($this->pathFindingInfo, $cellPosition);
                    }
                    if (($geographicCellType == $this->finishLineId)) {
                        if (($geographicCellType == $this->startLineId)) {
                            $this->pathFindingInfoFactory->addEndPathFindingNode_2($this->pathFindingInfo, $this->geographicMapInterface->getGeographicMapCellPositionFactoryInterface_0()->getInstance_7($this->geographicMapInterface, $cellPosition->getColumn_0(), $cellPosition->getRow_0(), $tiledLayer->getColumns_0(), $tiledLayer->getRows_0(), $tiledLayer->getCellWidth_0(), $tiledLayer->getCellHeight_0()));
                        } else {
                            $this->pathFindingInfoFactory->addEndPathFindingNode_2($this->pathFindingInfo, $cellPosition);
                        }
                    }
                    $raceTrackGeographicMapCellTypeFactory = $this->geographicMapInterface->getGeographicMapCellTypeFactory_0();
                    $geographicMapCellTypeFactory = \org\allbinary\media\graphics\geography\map\GeographicMapCellTypeFactory::getInstance_0();
                    if ($raceTrackGeographicMapCellTypeFactory->isPath_1($geographicMapCellTypeFactory->get_1($geographicCellType))) {
                        \org\allbinary\media\graphics\geography\map\racetrack\RaceTrackRoadsGeographicMapCellHistoryFactory::getInstance_0()->track_1($cellPosition);
                    } else {
                    }
                } catch (\Throwable $jxN71387) {
                    $jcN71387 = \JR::caught($jxN71387);
                    if (($jcN71387 instanceof \java\lang\Exception)) {
                        $e = $jcN71387;
                    $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
                    $this->pathFindingInfoFactory->logUtil->put_4((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($commonSeps->BRACKET_OPEN)->appendint_1($row)->append_1($commonSeps->BRACKET_CLOSE)->append_1($commonSeps->BRACKET_OPEN)->appendint_1($column)->append_1('] in [')->appendint_1(\count($this->mapArray))->append_1($commonSeps->BRACKET_CLOSE)->append_1($commonSeps->BRACKET_OPEN)->appendint_1(\count($this->mapArray[0]))->append_1($commonSeps->BRACKET_CLOSE)->toString_0(), $this, 'visit', $e);
                    throw \JR::t($e);
                    } else {
                        throw $jxN71387;
                    }
                }
            }
}

\org\allbinary\media\graphics\geography\map\racetrack\BasePathFindingInfoFactory::jclinit();
\org\allbinary\media\graphics\geography\map\racetrack\BasePathFindingInfoFactory_RaceTrackGeographicMapCellPositionFactoryInitVisitor::jclinit();

