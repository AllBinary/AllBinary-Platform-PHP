<?php
// Generated Code Do Not Modify
namespace org\allbinary\globals;

class UrlGlobalsInterface extends \java\lang\Object_ {
    public static $jci_UrlGlobalsInterface = false;

    public static function jclinit() {
        if (self::$jci_UrlGlobalsInterface) {
            return;
        }
        self::$jci_UrlGlobalsInterface = true;
    }

    public function initFields_UrlGlobalsInterface() {
        return $this;
    }

    public function jinit_UrlGlobalsInterface_0() {
        $this->jinit_Object_0();
        $this->initFields_UrlGlobalsInterface();
        return $this;
    }
    public function getMainPath_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function getTestHtmlPath_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function getWebappPath_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function isTestingMode_0() {
        return false;
    }
}

\org\allbinary\globals\UrlGlobalsInterface::jclinit();

