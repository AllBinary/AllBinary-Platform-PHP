<?php
// Generated Code Do Not Modify
namespace org\allbinary\servlet;

class BlisketServletUtil extends \java\lang\Object_ {
    public static $jci_BlisketServletUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BlisketServletUtil) {
            return;
        }
        self::$jci_BlisketServletUtil = true;
        self::$instance = (new \org\allbinary\servlet\BlisketServletUtil())->jinit_BlisketServletUtil_0();
    }

    public function initFields_BlisketServletUtil() {
        return $this;
    }

    public function jinit_BlisketServletUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_BlisketServletUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function init_1($request) {
        $urlGlobals = (new \org\allbinary\globals\AppUrlGlobals())->jinit_AppUrlGlobals_0();
        $urlGlobals->setWebappPath_1($request->getServletContext_0()->getRealPath_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR));
        \org\allbinary\globals\URLGLOBALS::init_1($urlGlobals);
        \org\allbinary\logic\system\loader\WebappClassLoaderInfo::setLoader_1(\JR::getClass($this)->getClassLoader_0());
    }
}

\org\allbinary\servlet\BlisketServletUtil::jclinit();

