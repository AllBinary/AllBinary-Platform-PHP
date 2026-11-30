<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os\linux;

class LinuxOS extends \org\allbinary\logic\system\os\GenericOperatingSystem {
    public static $jci_LinuxOS = false;

    public static function jclinit() {
        if (self::$jci_LinuxOS) {
            return;
        }
        self::$jci_LinuxOS = true;
    }

    public function initFields_LinuxOS() {
        return $this;
    }
    public function jinit_LinuxOS_0() {
        $this->jinit_GenericOperatingSystem_0();
        $this->initFields_LinuxOS();
        $this->scalable = true;
        return $this;
    }
    public function isAutoHide_0() {
        return true;
    }
}

\org\allbinary\logic\system\os\linux\LinuxOS::jclinit();

