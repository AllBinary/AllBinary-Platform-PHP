<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class RTSLayer2LogHelper extends \java\lang\Object_ {
    public static $jci_RTSLayer2LogHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RTSLayer2LogHelper) {
            return;
        }
        self::$jci_RTSLayer2LogHelper = true;
        self::$instance = (new \org\allbinary\game\layer\RTSLayer2LogHelper())->jinit_RTSLayer2LogHelper_0();
    }

    public function initFields_RTSLayer2LogHelper() {
        return $this;
    }

    public function jinit_RTSLayer2LogHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_RTSLayer2LogHelper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function steeringUp_1($pathFindingLayerInterface) {
    }
    public function steeringFireOrStop_1($pathFindingLayerInterface) {
    }
    public function buildingAbove_1($pathFindingLayerInterface) {
    }
    public function buildingChaseLeft_2($pathFindingLayerInterface, $angle) {
    }
    public function buildingChaseRight_2($pathFindingLayerInterface, $angle) {
    }
    public function buildingDown_1($pathFindingLayerInterface) {
    }
    public function buildingChaseDown_2($pathFindingLayerInterface, $angle) {
    }
    public function buildingChaseUp_2($pathFindingLayerInterface, $angle) {
    }
    public function buildingLeft_0() {
    }
    public function buildingRight_0() {
    }
}

\org\allbinary\game\layer\RTSLayer2LogHelper::jclinit();

