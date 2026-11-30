<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLImageSpecificFactory extends \java\lang\Object_ {
    public $updating = false;
    public static $jci_OpenGLImageSpecificFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLImageSpecificFactory) {
            return;
        }
        self::$jci_OpenGLImageSpecificFactory = true;
        self::$instance = (new \org\allbinary\image\opengles\OpenGLImageSpecificFactory())->jinit_OpenGLImageSpecificFactory_0();
    }

    public function initFields_OpenGLImageSpecificFactory() {
        $this->updating = false;
        return $this;
    }

    public function jinit_OpenGLImageSpecificFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLImageSpecificFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\image\opengles\OpenGLImageSpecificFactory::jclinit();

