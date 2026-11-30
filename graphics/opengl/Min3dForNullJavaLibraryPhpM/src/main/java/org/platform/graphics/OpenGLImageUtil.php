<?php
// Generated Code Do Not Modify
namespace org\platform\graphics;

class OpenGLImageUtil extends \org\allbinary\image\opengles\OpenGLImageUtilBase {
    public static $jci_OpenGLImageUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLImageUtil) {
            return;
        }
        self::$jci_OpenGLImageUtil = true;
        self::$instance = (new \org\platform\graphics\OpenGLImageUtil())->jinit_OpenGLImageUtil_0();
    }

    public function initFields_OpenGLImageUtil() {
        return $this;
    }

    public function jinit_OpenGLImageUtil_0() {
        $this->jinit_OpenGLImageUtilBase_0();
        $this->initFields_OpenGLImageUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\platform\graphics\OpenGLImageUtil::jclinit();

