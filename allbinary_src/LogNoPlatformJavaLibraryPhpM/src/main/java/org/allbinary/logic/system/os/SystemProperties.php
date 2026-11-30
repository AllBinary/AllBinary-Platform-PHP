<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os;

class SystemProperties extends \java\lang\Object_ {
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
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getArch_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getVersion_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getUserHomePath_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\logic\system\os\SystemProperties::jclinit();

