<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class AdvancedRTSLayerUtil extends \java\lang\Object_ {
    public static $jci_AdvancedRTSLayerUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AdvancedRTSLayerUtil) {
            return;
        }
        self::$jci_AdvancedRTSLayerUtil = true;
        self::$instance = (new \org\allbinary\game\layer\AdvancedRTSLayerUtil())->jinit_AdvancedRTSLayerUtil_0();
    }

    public function initFields_AdvancedRTSLayerUtil() {
        return $this;
    }

    public function jinit_AdvancedRTSLayerUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AdvancedRTSLayerUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function createFakeRTSLayerHashtable_1($baseRaceTrackGeographicMap) {
        $hashtable = \org\allbinary\game\layer\RTSLayerUtil::getInstance_0()->createFakeRTSLayerHashtable_1($baseRaceTrackGeographicMap);
        $hashtable->put_2(\org\allbinary\game\layer\waypoint\WorkWaypoint::$ID, \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(50));
        return $hashtable;
    }
}

\org\allbinary\game\layer\AdvancedRTSLayerUtil::jclinit();

