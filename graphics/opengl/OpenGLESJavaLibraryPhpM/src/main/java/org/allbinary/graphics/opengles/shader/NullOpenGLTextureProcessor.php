<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class NullOpenGLTextureProcessor extends \java\lang\Object_ {
    public static $jci_NullOpenGLTextureProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NullOpenGLTextureProcessor) {
            return;
        }
        self::$jci_NullOpenGLTextureProcessor = true;
        self::$instance = (new \org\allbinary\graphics\opengles\shader\OpenGLObject3dProcessor())->jinit_OpenGLObject3dProcessor_0();
    }

    public function initFields_NullOpenGLTextureProcessor() {
        return $this;
    }

    public function jinit_NullOpenGLTextureProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_NullOpenGLTextureProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\opengles\shader\NullOpenGLTextureProcessor::jclinit();

