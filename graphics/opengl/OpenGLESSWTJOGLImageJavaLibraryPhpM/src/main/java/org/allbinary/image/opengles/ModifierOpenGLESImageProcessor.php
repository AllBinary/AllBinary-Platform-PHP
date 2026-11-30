<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class ModifierOpenGLESImageProcessor extends \org\allbinary\image\opengles\OpenGLESImageProcessor {
    public static $jci_ModifierOpenGLESImageProcessor = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_ModifierOpenGLESImageProcessor) {
            return;
        }
        self::$jci_ModifierOpenGLESImageProcessor = true;
        self::$instanceC = (new \org\allbinary\image\opengles\ModifierOpenGLESImageProcessor())->jinit_ModifierOpenGLESImageProcessor_0();
    }

    public function initFields_ModifierOpenGLESImageProcessor() {
        return $this;
    }

    public function jinit_ModifierOpenGLESImageProcessor_0() {
        $this->jinit_OpenGLESImageProcessor_0();
        $this->initFields_ModifierOpenGLESImageProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function colorMask_5($gl, $red, $green, $blue, $alpha) {
        $gl->glColor4f_4($red, $green, $blue, $alpha);
    }
}

\org\allbinary\image\opengles\ModifierOpenGLESImageProcessor::jclinit();

