<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\midlet;

class LicenseLevelUtil extends \java\lang\Object_ {
    public static $jci_LicenseLevelUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LicenseLevelUtil) {
            return;
        }
        self::$jci_LicenseLevelUtil = true;
        self::$instance = (new \org\allbinary\game\midlet\LicenseLevelUtil())->jinit_LicenseLevelUtil_0();
    }

    public function initFields_LicenseLevelUtil() {
        return $this;
    }

    public function jinit_LicenseLevelUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_LicenseLevelUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getMaxLevel_2($maxLevel, $demoLevel) {
        return $demoLevel;
    }
}

\org\allbinary\game\midlet\LicenseLevelUtil::jclinit();

