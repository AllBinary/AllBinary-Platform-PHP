<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OpenGLThreadUtil extends \java\lang\Object_ {
    public static $jci_OpenGLThreadUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLThreadUtil) {
            return;
        }
        self::$jci_OpenGLThreadUtil = true;
        self::$instance = (new \org\allbinary\graphics\opengles\OpenGLThreadUtil())->jinit_OpenGLThreadUtil_0();
    }

    public function initFields_OpenGLThreadUtil() {
        return $this;
    }

    public function jinit_OpenGLThreadUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLThreadUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function set_1($glSurfaceView) {
    }
    public function onPause_0() {
    }
    public function onResume_0() {
    }
}

\org\allbinary\graphics\opengles\OpenGLThreadUtil::jclinit();

