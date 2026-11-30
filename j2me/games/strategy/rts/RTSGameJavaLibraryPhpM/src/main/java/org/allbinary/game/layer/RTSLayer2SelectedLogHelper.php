<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class RTSLayer2SelectedLogHelper extends \org\allbinary\game\layer\RTSLayer2LogHelper {
    public $logUtil = null;
    public $TRACK_TO_FIRE_OR_MOVE = null;
    public $BUILDING_CHASE = null;
    public static $jci_RTSLayer2SelectedLogHelper = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_RTSLayer2SelectedLogHelper) {
            return;
        }
        self::$jci_RTSLayer2SelectedLogHelper = true;
        self::$instanceC = (new \org\allbinary\game\layer\RTSLayer2SelectedLogHelper())->jinit_RTSLayer2SelectedLogHelper_0();
    }

    public function initFields_RTSLayer2SelectedLogHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->TRACK_TO_FIRE_OR_MOVE = 'trackTo:fireOrMove';
        $this->BUILDING_CHASE = 'buildingChase';
        return $this;
    }

    public function jinit_RTSLayer2SelectedLogHelper_0() {
        $this->jinit_RTSLayer2LogHelper_0();
        $this->initFields_RTSLayer2SelectedLogHelper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function steeringUp_1($pathFindingLayerInterface) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($pathFindingLayerInterface->getName_0())->append_1(' steering - Up')->toString_0(), $this, $this->TRACK_TO_FIRE_OR_MOVE);
    }
    public function steeringFireOrStop_1($pathFindingLayerInterface) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($pathFindingLayerInterface->getName_0())->append_1(' steering - Fire/All Stop')->toString_0(), $this, $this->TRACK_TO_FIRE_OR_MOVE);
    }
    public function buildingAbove_1($pathFindingLayerInterface) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($pathFindingLayerInterface->getName_0())->append_1(' Building Above')->toString_0(), $this, $this->BUILDING_CHASE);
    }
    public function buildingChaseLeft_2($pathFindingLayerInterface, $angle) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($pathFindingLayerInterface->getName_0())->append_1(' steering - Going Left: ')->appendint_1($angle)->toString_0(), $this, $this->BUILDING_CHASE);
    }
    public function buildingChaseRight_2($pathFindingLayerInterface, $angle) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($pathFindingLayerInterface->getName_0())->append_1(' steering - Going Right: ')->appendint_1($angle)->toString_0(), $this, $this->BUILDING_CHASE);
    }
    public function buildingDown_1($pathFindingLayerInterface) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($pathFindingLayerInterface->getName_0())->append_1(' Building Below')->toString_0(), $this, $this->BUILDING_CHASE);
    }
    public function buildingChaseDown_2($pathFindingLayerInterface, $angle) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($pathFindingLayerInterface->getName_0())->append_1(' steering - Going Down: ')->appendint_1($angle)->toString_0(), $this, $this->BUILDING_CHASE);
    }
    public function buildingChaseUp_2($pathFindingLayerInterface, $angle) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($pathFindingLayerInterface->getName_0())->append_1(' steering - Going Up: ')->appendint_1($angle)->toString_0(), $this, $this->BUILDING_CHASE);
    }
    public function buildingLeft_1($pathFindingLayerInterface) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($pathFindingLayerInterface->getName_0())->append_1(' Building Left')->toString_0(), $this, $this->BUILDING_CHASE);
    }
    public function buildingRight_1($pathFindingLayerInterface) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($pathFindingLayerInterface->getName_0())->append_1(' Building Right')->toString_0(), $this, $this->BUILDING_CHASE);
    }
}

\org\allbinary\game\layer\RTSLayer2SelectedLogHelper::jclinit();

