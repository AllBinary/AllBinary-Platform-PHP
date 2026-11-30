<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os;

class OperatingSystems extends \java\lang\Object_ {
    public $LINUX = null;
    public $WINDOWS = null;
    public $SOLARIS = null;
    public $WINDOWS2000 = null;
    public $WINDOWS_NT = null;
    public $WINDOWS_10 = null;
    public $WINDOWS_11 = null;
    public $WINDOWS_VISTA = null;
    public $WINDOWS_XP = null;
    public $ANDROID = null;
    public $HARMONY = null;
    public $unknownSpecificOSAllowed = false;
    public static $jci_OperatingSystems = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OperatingSystems) {
            return;
        }
        self::$jci_OperatingSystems = true;
        self::$instance = (new \org\allbinary\logic\system\os\OperatingSystems())->jinit_OperatingSystems_0();
    }

    public function initFields_OperatingSystems() {
        $this->LINUX = 'Linux';
        $this->WINDOWS = 'Windows';
        $this->SOLARIS = 'Solaris';
        $this->WINDOWS2000 = 'Windows 2000';
        $this->WINDOWS_NT = 'Windows NT';
        $this->WINDOWS_10 = 'Windows 10';
        $this->WINDOWS_11 = 'Windows 11';
        $this->WINDOWS_VISTA = 'Windows Vista';
        $this->WINDOWS_XP = 'Windows XP';
        $this->ANDROID = $this->LINUX;
        $this->HARMONY = 'HarmonyOS';
        $this->unknownSpecificOSAllowed = true;
        return $this;
    }
    public function jinit_OperatingSystems_0() {
        $this->jinit_Object_0();
        $this->initFields_OperatingSystems();
        return $this;
    }
    public function isUnknownSpecificOSAllowed_0() {
        return $this->unknownSpecificOSAllowed;
    }
    public function setUnknownSpecificOSAllowed_1($aUnknownSpecificOSAllowed) {
        $this->unknownSpecificOSAllowed = $aUnknownSpecificOSAllowed;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\system\os\OperatingSystems::jclinit();

