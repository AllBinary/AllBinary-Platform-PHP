<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class WaypointRunnableLogHelper extends \java\lang\Object_ {
    public static $jci_WaypointRunnableLogHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_WaypointRunnableLogHelper) {
            return;
        }
        self::$jci_WaypointRunnableLogHelper = true;
        self::$instance = (new \org\allbinary\game\layer\waypoint\WaypointRunnableLogHelper())->jinit_WaypointRunnableLogHelper_0();
    }

    public function initFields_WaypointRunnableLogHelper() {
        return $this;
    }

    public function jinit_WaypointRunnableLogHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_WaypointRunnableLogHelper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function start_1($pathFindingLayerInterface) {
    }
    public function end_1($pathFindingLayerInterface) {
    }
}

\org\allbinary\game\layer\waypoint\WaypointRunnableLogHelper::jclinit();

