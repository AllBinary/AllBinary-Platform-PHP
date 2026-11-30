<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class RTSLayerSelectedLogHelper extends \org\allbinary\game\layer\RTSLayerLogHelper {
    public $logUtil = null;
    public $commonSeps = null;
    public $positionStrings = null;
    public $TRACKTO_TURNTO = null;
    public static $jci_RTSLayerSelectedLogHelper = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_RTSLayerSelectedLogHelper) {
            return;
        }
        self::$jci_RTSLayerSelectedLogHelper = true;
        self::$instanceC = (new \org\allbinary\game\layer\RTSLayerSelectedLogHelper())->jinit_RTSLayerSelectedLogHelper_0();
    }

    public function initFields_RTSLayerSelectedLogHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->positionStrings = \org\allbinary\math\PositionStrings::getInstance_0();
        $this->TRACKTO_TURNTO = 'trackTo:turnTo';
        return $this;
    }

    public function jinit_RTSLayerSelectedLogHelper_0() {
        $this->jinit_RTSLayerLogHelper_0();
        $this->initFields_RTSLayerSelectedLogHelper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function setClosestGeographicMapCellHistory_2($associatedAdvancedRTSGameLayer, $pathsList) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START);
        $stringBuffer->appendint_1($pathsList->size_0());
        $stringBuffer->append_1(' -> ');
        $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($pathsList));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: setClosestGeographicMapCellHistory');
    }
    public function trackTo_5($associatedAdvancedRTSGameLayer, $nextUnvisitedPathGeographicMapCellPosition, $dx, $dy, $reason) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($nextUnvisitedPathGeographicMapCellPosition));
        $stringBuffer->append_1($this->positionStrings->DX_LABEL);
        $stringBuffer->appendint_1($dx);
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($this->positionStrings->DY_LABEL);
        $stringBuffer->appendint_1($dy);
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($reason);
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: trackTo');
    }
    public function turnTo_8($associatedAdvancedRTSGameLayer, $dx, $dy, $angleInfo, $angle, $movementAngle, $evading, $targetAngle) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1(' steering - ');
        $stringBuffer->append_1($this->positionStrings->DX_LABEL);
        $stringBuffer->appendint_1($dx);
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($this->positionStrings->DY_LABEL);
        $stringBuffer->appendint_1($dy);
        $stringBuffer->append_1(' angle: ');
        $stringBuffer->appendint_1($angle);
        $stringBuffer->append_1(' movementAngle: ');
        $stringBuffer->append_1($movementAngle->name);
        $stringBuffer->append_1($this->commonSeps->FORWARD_SLASH);
        $stringBuffer->appendshort_1($movementAngle->getValue_0());
        if (($angleInfo !== null)) {
            $angleIncrement = $angleInfo->getAngleIncrementInfo_0()->getAngleIncrement_0();
            $stringBuffer->append_1(' angleIncrement: ');
            $stringBuffer->appendshort_1($angleIncrement);
        }
        $stringBuffer->append_1(' Evading: ');
        $stringBuffer->appendboolean_1($evading);
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->TRACKTO_TURNTO);
    }
    public function doneMoving_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' steering - done moving 0,0')->toString_0(), $this, $this->TRACKTO_TURNTO);
    }
    public function closeEnough_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' steering - close enough')->toString_0(), $this, $this->TRACKTO_TURNTO);
    }
    public function movingLeft_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' steering - allow movingLeft')->toString_0(), $this, $this->TRACKTO_TURNTO);
    }
    public function movingRight_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' steering - allow movingRight')->toString_0(), $this, $this->TRACKTO_TURNTO);
    }
    public function movingUp_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' steering - allow movingUp')->toString_0(), $this, $this->TRACKTO_TURNTO);
    }
    public function movingDown_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' steering - allow movingDown')->toString_0(), $this, $this->TRACKTO_TURNTO);
    }
    public function currentMoveEnded_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' steering - correct angle, but movement not needed for current deltas so reseting movement angle')->toString_0(), $this, $this->TRACKTO_TURNTO);
    }
    public function evade_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' steering - evade')->toString_0(), $this, $this->TRACKTO_TURNTO);
    }
    public function rotateLeft_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' steering - rotating left')->toString_0(), $this, $this->TRACKTO_TURNTO);
    }
    public function rotateRight_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' steering - rotating right')->toString_0(), $this, $this->TRACKTO_TURNTO);
    }
    public function handle_2($associatedAdvancedRTSGameLayer, $movementAngle) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' steering - movementAngle: ')->append_1($movementAngle->name)->append_1($this->commonSeps->FORWARD_SLASH)->appendshort_1($movementAngle->getValue_0())->toString_0(), $this, $this->TRACKTO_TURNTO);
    }
    public function noRotation_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' steering - Do not rotate')->toString_0(), $this, $this->TRACKTO_TURNTO);
    }
    public function notOnPath_4($associatedAdvancedRTSGameLayer, $geographicMapCellHistory, $currentGeographicMapCellPosition, $pathList) {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->appendint_1($geographicMapCellHistory->getTotalVisited_0())->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($stringUtil->toString_1($currentGeographicMapCellPosition))->append_1(' - trying to move but not on path: ')->append_1($stringUtil->toString_1($pathList))->toString_0(), $this, 'turnTo');
    }
}

\org\allbinary\game\layer\RTSLayerSelectedLogHelper::jclinit();

