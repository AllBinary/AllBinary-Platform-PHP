<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OpenGLFeatureUtil extends \java\lang\Object_ {
    public $anyThreed = false;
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
        $openGLConfiguration = \org\allbinary\graphics\opengles\OpenGLConfiguration::getInstance_0();
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $openGLFeatureFactory = \org\allbinary\graphics\opengles\OpenGLFeatureFactory::getInstance_0();
        $this->anyThreed = ($openGLConfiguration->isOpenGL_0() && (($features->isFeature_1($openGLFeatureFactory->OPENGL_2D_AND_3D) || $features->isFeature_1($openGLFeatureFactory->OPENGL_3D))));
        return $this;
    }
    public function isAnyThreed_0() {
        return $this->anyThreed;
    }
}

\org\allbinary\graphics\opengles\OpenGLFeatureUtil::jclinit();

