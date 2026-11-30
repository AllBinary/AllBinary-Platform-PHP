<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESImageExclusionUtil extends \java\lang\Object_ {
    public $list = null;
    public static $jci_OpenGLESImageExclusionUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLESImageExclusionUtil) {
            return;
        }
        self::$jci_OpenGLESImageExclusionUtil = true;
        self::$instance = (new \org\allbinary\image\opengles\OpenGLESImageExclusionUtil())->jinit_OpenGLESImageExclusionUtil_0();
    }

    public function initFields_OpenGLESImageExclusionUtil() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_OpenGLESImageExclusionUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLESImageExclusionUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function isCustomScaling_1($image) {
        return false;
    }
}

\org\allbinary\image\opengles\OpenGLESImageExclusionUtil::jclinit();

