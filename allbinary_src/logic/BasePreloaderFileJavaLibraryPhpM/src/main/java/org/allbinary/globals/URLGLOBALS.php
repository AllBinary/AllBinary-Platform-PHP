<?php
// Generated Code Do Not Modify
namespace org\allbinary\globals;

class URLGLOBALS extends \java\lang\Object_ {
    public static $jci_URLGLOBALS = false;
    public static $urlGlobalsInterface = null;

    public static function jclinit() {
        if (self::$jci_URLGLOBALS) {
            return;
        }
        self::$jci_URLGLOBALS = true;
        self::$urlGlobalsInterface = \org\allbinary\globals\AppUrlGlobals::$NULL_APP_URL_GLOBALS;
    }

    public function initFields_URLGLOBALS() {
        return $this;
    }

    public function jinit_URLGLOBALS_0() {
        $this->jinit_Object_0();
        $this->initFields_URLGLOBALS();
        return $this;
    }
    public static function init_1($urlGlobalsInterface) {
        self::$urlGlobalsInterface = $urlGlobalsInterface;
    }
    public static function isTestingMode_0() {
        return self::$urlGlobalsInterface->isTestingMode_0();
    }
    public static function getWebappPath_0() {
        return self::$urlGlobalsInterface->getWebappPath_0();
    }
    public static function getTestHtmlPath_0() {
        return self::$urlGlobalsInterface->getTestHtmlPath_0();
    }
    public static function getMainPath_0() {
        return self::$urlGlobalsInterface->getMainPath_0();
    }
}

\org\allbinary\globals\URLGLOBALS::jclinit();

