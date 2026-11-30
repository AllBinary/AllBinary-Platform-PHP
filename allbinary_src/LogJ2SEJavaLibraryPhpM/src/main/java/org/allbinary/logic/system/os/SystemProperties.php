<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os;

class SystemProperties extends \java\lang\Object_ {
    public $OS_NAME = null;
    public $OS_ARCH = null;
    public $OS_VERSION = null;
    public $USER_HOME = null;
    public static $jci_SystemProperties = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SystemProperties) {
            return;
        }
        self::$jci_SystemProperties = true;
        self::$instance = (new \org\allbinary\logic\system\os\SystemProperties())->jinit_SystemProperties_0();
    }

    public function initFields_SystemProperties() {
        $this->OS_NAME = 'os.name';
        $this->OS_ARCH = 'os.arch';
        $this->OS_VERSION = 'os.version';
        $this->USER_HOME = 'user.home';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_SystemProperties_0() {
        $this->jinit_Object_0();
        $this->initFields_SystemProperties();
        return $this;
    }
    public function getName_0() {
        return \java\lang\System::getProperty_1($this->OS_NAME);
    }
    public function getArch_0() {
        return \java\lang\System::getProperty_1($this->OS_ARCH);
    }
    public function getVersion_0() {
        return \java\lang\System::getProperty_1($this->OS_VERSION);
    }
    public function getUserHomePath_0() {
        return \java\lang\System::getProperty_1($this->USER_HOME);
    }
}

\org\allbinary\logic\system\os\SystemProperties::jclinit();

