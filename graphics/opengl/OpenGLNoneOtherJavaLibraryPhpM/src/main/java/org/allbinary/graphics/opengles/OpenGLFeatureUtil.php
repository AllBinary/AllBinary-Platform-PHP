<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OpenGLFeatureUtil extends \java\lang\Object_ {
    public static $jci_OpenGLFeatureUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLFeatureUtil) {
            return;
        }
        self::$jci_OpenGLFeatureUtil = true;
        self::$instance = (new \org\allbinary\graphics\opengles\OpenGLFeatureUtil())->jinit_OpenGLFeatureUtil_0();
    }

    public function initFields_OpenGLFeatureUtil() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_OpenGLFeatureUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLFeatureUtil();
        return $this;
    }
    public function isAnyThreed_0() {
        return false;
    }
}

\org\allbinary\graphics\opengles\OpenGLFeatureUtil::jclinit();

