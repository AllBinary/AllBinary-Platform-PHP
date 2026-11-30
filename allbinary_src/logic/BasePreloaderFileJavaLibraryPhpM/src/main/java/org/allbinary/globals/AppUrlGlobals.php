<?php
// Generated Code Do Not Modify
namespace org\allbinary\globals;

class AppUrlGlobals extends \org\allbinary\globals\UrlGlobalsInterface {
    public $path = null;
    public static $jci_AppUrlGlobals = false;
    public static $NULL_APP_URL_GLOBALS = null;

    public static function jclinit() {
        if (self::$jci_AppUrlGlobals) {
            return;
        }
        self::$jci_AppUrlGlobals = true;
        self::$NULL_APP_URL_GLOBALS = (new \org\allbinary\globals\AppUrlGlobals())->jinit_AppUrlGlobals_0();
    }

    public function initFields_AppUrlGlobals() {
        $this->path = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }

    public function jinit_AppUrlGlobals_0() {
        $this->jinit_UrlGlobalsInterface_0();
        $this->initFields_AppUrlGlobals();
        return $this;
    }
    public function isTestingMode_0() {
        return false;
    }
    public function getWebappPath_0() {
        return $this->path;
    }
    public function setWebappPath_1($path) {
        $this->path = $path;
        if ((!((\JS::endsWith_1($this->path, "\\") || \JS::endsWith_1($this->path, '/'))))) {
            $this->path = (\JR::s($this->path) . "\\");
        }
    }
    public function getTestHtmlPath_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function getMainPath_0() {
        return $this->path;
    }
}

\org\allbinary\globals\AppUrlGlobals::jclinit();

