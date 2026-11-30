<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OpenGLUtil extends \java\lang\Object_ {
    public static $jci_OpenGLUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLUtil) {
            return;
        }
        self::$jci_OpenGLUtil = true;
        self::$instance = (new \org\allbinary\graphics\opengles\OpenGLUtil())->jinit_OpenGLUtil_0();
    }

    public function initFields_OpenGLUtil() {
        return $this;
    }

    public function jinit_OpenGLUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function addImage_1($image) {
        return $image;
    }
    public function clear_0() {
    }
    public function addRunnable_1($runnable) {
    }
}

\org\allbinary\graphics\opengles\OpenGLUtil::jclinit();

