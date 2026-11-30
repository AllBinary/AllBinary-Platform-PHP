<?php
// Generated Code Do Not Modify
namespace org\allbinary\debug;

class NoDebug extends \java\lang\Object_ implements \org\allbinary\debug\DebugInterface {
    public static $jci_NoDebug = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_NoDebug) {
            return;
        }
        self::$jci_NoDebug = true;
        self::$SINGLETON = (new \org\allbinary\debug\NoDebug())->jinit_NoDebug_0();
    }

    public function initFields_NoDebug() {
        return $this;
    }

    public function jinit_NoDebug_0() {
        $this->jinit_Object_0();
        $this->initFields_NoDebug();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function start_0() {
    }
    public function stop_0() {
    }
    public function getMaxTime_0() {
        return 10000;
    }
    public function getStartTime_0() {
        return 0;
    }
    public function isRunning_0() {
        return false;
    }
}

\org\allbinary\debug\NoDebug::jclinit();

