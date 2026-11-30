<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OrthogonalLightingOpenGLProcessorFactory extends \java\lang\Object_ {
    public $sceneLightingOrthogonalModeOpenGLProcessor = null;
    public $sceneLightsOrthogonalModeOpenGLProcessor = null;
    public static $jci_OrthogonalLightingOpenGLProcessorFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OrthogonalLightingOpenGLProcessorFactory) {
            return;
        }
        self::$jci_OrthogonalLightingOpenGLProcessorFactory = true;
        self::$instance = (new \org\allbinary\graphics\opengles\OrthogonalLightingOpenGLProcessorFactory())->jinit_OrthogonalLightingOpenGLProcessorFactory_0();
    }

    public function initFields_OrthogonalLightingOpenGLProcessorFactory() {
        $this->sceneLightingOrthogonalModeOpenGLProcessor = \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0();
        $this->sceneLightsOrthogonalModeOpenGLProcessor = \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0();
        return $this;
    }

    public function jinit_OrthogonalLightingOpenGLProcessorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OrthogonalLightingOpenGLProcessorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\opengles\OrthogonalLightingOpenGLProcessorFactory::jclinit();

