<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class WaypointInfoHudPaintableSingleton extends \java\lang\Object_ {
    public static $jci_WaypointInfoHudPaintableSingleton = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_WaypointInfoHudPaintableSingleton) {
            return;
        }
        self::$jci_WaypointInfoHudPaintableSingleton = true;
        self::$instance = (new \org\allbinary\game\layer\waypoint\WaypointInfoHudPaintable())->jinit_WaypointInfoHudPaintable_0();
    }

    public function initFields_WaypointInfoHudPaintableSingleton() {
        return $this;
    }

    public function jinit_WaypointInfoHudPaintableSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_WaypointInfoHudPaintableSingleton();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\layer\waypoint\WaypointInfoHudPaintableSingleton::jclinit();

