<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\loader;

class WebappClassLoaderInfo extends \java\lang\Object_ {
    public static $jci_WebappClassLoaderInfo = false;
    public static $classLoader = null;

    public static function jclinit() {
        if (self::$jci_WebappClassLoaderInfo) {
            return;
        }
        self::$jci_WebappClassLoaderInfo = true;
        self::$classLoader = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_WebappClassLoaderInfo() {
        return $this;
    }
    public function jinit_WebappClassLoaderInfo_0() {
        $this->jinit_Object_0();
        $this->initFields_WebappClassLoaderInfo();
        return $this;
    }
    public static function setLoader_1($classLoader) {
        self::$classLoader = $classLoader;
    }
    public static function getLoader_0() {
        return self::$classLoader;
    }
}

\org\allbinary\logic\system\loader\WebappClassLoaderInfo::jclinit();

