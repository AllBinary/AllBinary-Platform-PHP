<?php
// Generated Code Do Not Modify
namespace org\allbinary\time;

class LicenseStupidTimerFactory extends \java\lang\Object_ {
    public static $jci_LicenseStupidTimerFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LicenseStupidTimerFactory) {
            return;
        }
        self::$jci_LicenseStupidTimerFactory = true;
        self::$instance = (new \org\allbinary\time\StupidTimer())->jinit_StupidTimer_0();
    }

    public function initFields_LicenseStupidTimerFactory() {
        return $this;
    }

    public function jinit_LicenseStupidTimerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LicenseStupidTimerFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\time\LicenseStupidTimerFactory::jclinit();

