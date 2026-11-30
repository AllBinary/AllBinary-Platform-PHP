<?php
// Generated Code Do Not Modify
namespace org\allbinary\globals;

class WebAppUrlGlobals extends \org\allbinary\globals\UrlGlobalsInterface {
    public $path = null;
    public $isWebappPathSet = false;
    public static $jci_WebAppUrlGlobals = false;

    public static function jclinit() {
        if (self::$jci_WebAppUrlGlobals) {
            return;
        }
        self::$jci_WebAppUrlGlobals = true;
    }

    public function initFields_WebAppUrlGlobals() {
        $this->isWebappPathSet = false;
        return $this;
    }

    public function jinit_WebAppUrlGlobals_0() {
        $this->jinit_UrlGlobalsInterface_0();
        $this->initFields_WebAppUrlGlobals();
        return $this;
    }
    public function isTestingMode_0() {
        return \org\allbinary\business\init\InitInfo::getInstance_0()->isTesting_0();
    }
    public function getWebappPath_0() {
        return $this->path;
    }
    public function setWebappPath_1($path) {
        $path = $path;
        $this->isWebappPathSet = true;
    }
    public function getTestHtmlPath_0() {
        return \org\allbinary\business\init\InitInfo::getInstance_0()->getTestHtmlPath_0();
    }
    public function getMainPath_0() {
        $mainPath = \org\allbinary\business\init\InitInfo::getInstance_0()->getMainPath_0();
        if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($mainPath))) {
            return $mainPath;
        } else if ($this->isWebappPathSet) {
            return $this->getWebappPath_0();
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Webapp Path is not set'));
        }
    }
}

\org\allbinary\globals\WebAppUrlGlobals::jclinit();

