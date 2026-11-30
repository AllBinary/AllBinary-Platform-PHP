<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os\solaris;

class SolarisOS extends \org\allbinary\logic\system\os\GenericOperatingSystem {
    public static $jci_SolarisOS = false;

    public static function jclinit() {
        if (self::$jci_SolarisOS) {
            return;
        }
        self::$jci_SolarisOS = true;
    }

    public function initFields_SolarisOS() {
        return $this;
    }
    public function jinit_SolarisOS_0() {
        $this->jinit_GenericOperatingSystem_0();
        $this->initFields_SolarisOS();
        $this->scalable = true;
        return $this;
    }
    public function isAutoHide_0() {
        return true;
    }
}

\org\allbinary\logic\system\os\solaris\SolarisOS::jclinit();

