<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class WaypointRunnableSelectedLogHelper extends \org\allbinary\game\layer\waypoint\WaypointRunnableLogHelper {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_WaypointRunnableSelectedLogHelper = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_WaypointRunnableSelectedLogHelper) {
            return;
        }
        self::$jci_WaypointRunnableSelectedLogHelper = true;
        self::$instanceC = (new \org\allbinary\game\layer\waypoint\WaypointRunnableSelectedLogHelper())->jinit_WaypointRunnableSelectedLogHelper_0();
    }

    public function initFields_WaypointRunnableSelectedLogHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_WaypointRunnableSelectedLogHelper_0() {
        $this->jinit_WaypointRunnableLogHelper_0();
        $this->initFields_WaypointRunnableSelectedLogHelper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function start_1($pathFindingLayerInterface) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($pathFindingLayerInterface->getName_0())->append_1($this->commonStrings->START_RUNNABLE)->toString_0(), $this, $this->commonStrings->RUN);
    }
    public function end_1($pathFindingLayerInterface) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($pathFindingLayerInterface->getName_0())->append_1($this->commonStrings->END_RUNNABLE)->toString_0(), $this, $this->commonStrings->RUN);
    }
}

\org\allbinary\game\layer\waypoint\WaypointRunnableSelectedLogHelper::jclinit();

