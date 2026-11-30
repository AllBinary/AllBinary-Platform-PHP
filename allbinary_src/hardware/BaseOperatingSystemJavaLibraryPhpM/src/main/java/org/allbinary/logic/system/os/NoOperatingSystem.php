<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os;

class NoOperatingSystem extends \org\allbinary\logic\system\os\GenericOperatingSystem {
    public static $jci_NoOperatingSystem = false;
    public static $NO_OPERATING_SYSTEM = null;

    public static function jclinit() {
        if (self::$jci_NoOperatingSystem) {
            return;
        }
        self::$jci_NoOperatingSystem = true;
        self::$NO_OPERATING_SYSTEM = (new \org\allbinary\logic\system\os\GenericOperatingSystem())->jinit_GenericOperatingSystem_0();
    }

    public function initFields_NoOperatingSystem() {
        return $this;
    }
    public function jinit_NoOperatingSystem_0() {
        $this->jinit_GenericOperatingSystem_0();
        $this->initFields_NoOperatingSystem();
        return $this;
    }
}

\org\allbinary\logic\system\os\NoOperatingSystem::jclinit();

