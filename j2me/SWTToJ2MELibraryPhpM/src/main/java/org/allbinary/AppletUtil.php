<?php
// Generated Code Do Not Modify
namespace org\allbinary;

class AppletUtil extends \java\lang\Object_ {
    public static $jci_AppletUtil = false;
    public static $applet = false;

    public static function jclinit() {
        if (self::$jci_AppletUtil) {
            return;
        }
        self::$jci_AppletUtil = true;
    }

    public function initFields_AppletUtil() {
        return $this;
    }
    public function jinit_AppletUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AppletUtil();
        return $this;
    }
    public static function setApplet_0() {
        self::$applet = true;
    }
    public static function isAppletLoader_1($anyType) {
        return self::$applet;
    }
}

\org\allbinary\AppletUtil::jclinit();

