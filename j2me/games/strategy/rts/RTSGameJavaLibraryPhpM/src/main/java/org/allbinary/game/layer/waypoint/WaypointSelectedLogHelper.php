<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class WaypointSelectedLogHelper extends \org\allbinary\game\layer\waypoint\WaypointLogHelper {
    public $logUtil = null;
    public $commonSeps = null;
    public $stringUtil = null;
    public static $jci_WaypointSelectedLogHelper = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_WaypointSelectedLogHelper) {
            return;
        }
        self::$jci_WaypointSelectedLogHelper = true;
        self::$instanceC = (new \org\allbinary\game\layer\waypoint\WaypointSelectedLogHelper())->jinit_WaypointSelectedLogHelper_0();
    }

    public function initFields_WaypointSelectedLogHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        return $this;
    }

    public function jinit_WaypointSelectedLogHelper_0() {
        $this->jinit_WaypointLogHelper_0();
        $this->initFields_WaypointSelectedLogHelper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function onWaypointEvent_2($associatedAdvancedRTSGameLayer, $advancedRTSGameLayer) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1(' onWaypointEvent: ');
        $stringBuffer->append_1($advancedRTSGameLayer->getName_0());
        if (($advancedRTSGameLayer->getParentLayer_0() !== null)) {
            $stringBuffer->append_1(' With Parent: ');
            $stringBuffer->append_1($advancedRTSGameLayer->getParentLayer_0()->getName_0());
        }
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'onWaypointEvent');
    }
    public function addWaypointFromBuilding_2($associatedAdvancedRTSGameLayer, $advancedRTSGameLayer) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1(' Adding Waypoint: ');
        $stringBuffer->append_1($advancedRTSGameLayer->getName_0());
        if (($advancedRTSGameLayer->getParentLayer_0() !== null)) {
            $stringBuffer->append_1(' With Parent: ');
            $stringBuffer->append_1($advancedRTSGameLayer->getParentLayer_0()->getName_0());
        }
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: onWaypointEvent');
    }
    public function addWaypointFromBuildingList_3($associatedAdvancedRTSGameLayer, $advancedRTSGameLayer, $list) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1(' Waypoints: ');
        $stringBuffer->append_1($this->stringUtil->toString_1($list));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: onWaypointEvent');
    }
    public function insertWaypoint_4($associatedAdvancedRTSGameLayer, $index, $rtsLayer, $waypointName) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($waypointName);
        $stringBuffer->append_1(' Insert: ');
        $stringBuffer->append_1($rtsLayer->getName_0());
        $stringBuffer->append_1(' for Waypoint: ');
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: insertWaypoint');
    }
    public function insertWaypointList_5($associatedAdvancedRTSGameLayer, $index, $rtsLayer, $waypointName, $list) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($waypointName);
        $stringBuffer->append_1(' Insert: ');
        $stringBuffer->append_1($rtsLayer->getName_0());
        $stringBuffer->append_1(' Waypoints: ');
        $stringBuffer->append_1($this->stringUtil->toString_1($list));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: insertWaypoint');
    }
    public function setRandomGeographicMapCellHistoryList_2($associatedAdvancedRTSGameLayer, $pathsList) {
        $size = $pathsList->size_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START);
        $stringBuffer->appendint_1($size);
        $stringBuffer->append_1(' -> ');
        $stringBuffer->append_1($this->stringUtil->toString_1($pathsList));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: setRandomGeographicMapCellHistory');
    }
    public function moveAwayFromBuilding_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' Trying to move away from building')->toString_0(), $this, 'selected: moveAwayFromBuilding');
    }
    public function needToMove_2($associatedAdvancedRTSGameLayer, $unitWaypointBehavior) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1($unitWaypointBehavior->getMovementLogicAsString_0())->toString_0(), $this, 'needToMove');
    }
    public function setRandomGeographicMapCellHistory_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' pathsList is null')->toString_0(), $this, 'setRandomGeographicMapCellHistory');
    }
    public function setCurrentPathGeographicMapCellPosition_3($associatedAdvancedRTSGameLayer, $existingCurrentPathGeographicMapCellPosition, $currentPathGeographicMapCellPosition) {
        if (($existingCurrentPathGeographicMapCellPosition === null)) {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' currentPathGeographicMapCellPosition: ')->append_1($this->stringUtil->toString_1($currentPathGeographicMapCellPosition))->toString_0(), $this, 'setCurrentPathGeographicMapCellPosition');
        }
    }
    public function setNextUnvisitedPathGeographicMapCellPosition_3($associatedAdvancedRTSGameLayer, $existingNextUnvisitedPathGeographicMapCellPosition, $nextUnvisitedPathGeographicMapCellPosition) {
        if (($existingNextUnvisitedPathGeographicMapCellPosition !== $nextUnvisitedPathGeographicMapCellPosition)) {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' nextUnvisitedPathGeographicMapCellPosition: ')->append_1($this->stringUtil->toString_1($nextUnvisitedPathGeographicMapCellPosition))->toString_0(), $this, 'setNextUnvisitedPathGeographicMapCellPosition');
        }
    }
}

\org\allbinary\game\layer\waypoint\WaypointSelectedLogHelper::jclinit();

