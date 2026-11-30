<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os\windows;

class WindowsOS extends \org\allbinary\logic\system\os\GenericOperatingSystem {
    public static $jci_WindowsOS = false;

    public static function jclinit() {
        if (self::$jci_WindowsOS) {
            return;
        }
        self::$jci_WindowsOS = true;
    }

    public function initFields_WindowsOS() {
        return $this;
    }
    public function jinit_WindowsOS_0() {
        $this->jinit_GenericOperatingSystem_0();
        $this->initFields_WindowsOS();
        $this->scalable = true;
        return $this;
    }
    public function isAutoHide_0() {
        return true;
    }
}

\org\allbinary\logic\system\os\windows\WindowsOS::jclinit();

