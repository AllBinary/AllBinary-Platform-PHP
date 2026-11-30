<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OpenGLVUtil extends \org\allbinary\graphics\opengles\OpenGLVUtilBase {
    public static $jci_OpenGLVUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLVUtil) {
            return;
        }
        self::$jci_OpenGLVUtil = true;
        self::$instance = (new \org\allbinary\graphics\opengles\OpenGLVUtil())->jinit_OpenGLVUtil_0();
    }

    public function initFields_OpenGLVUtil() {
        return $this;
    }

    public function jinit_OpenGLVUtil_0() {
        $this->jinit_OpenGLVUtilBase_0();
        $this->initFields_OpenGLVUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\opengles\OpenGLVUtil::jclinit();

