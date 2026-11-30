<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLStrings extends \java\lang\Object_ {
    public $GL_ERROR_LABEL = null;
    public $SET = null;
    public static $jci_OpenGLStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLStrings) {
            return;
        }
        self::$jci_OpenGLStrings = true;
        self::$instance = (new \org\allbinary\image\opengles\OpenGLStrings())->jinit_OpenGLStrings_0();
    }

    public function initFields_OpenGLStrings() {
        $this->GL_ERROR_LABEL = 'GLError: ';
        $this->SET = 'set(GL10)';
        return $this;
    }

    public function jinit_OpenGLStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\image\opengles\OpenGLStrings::jclinit();

