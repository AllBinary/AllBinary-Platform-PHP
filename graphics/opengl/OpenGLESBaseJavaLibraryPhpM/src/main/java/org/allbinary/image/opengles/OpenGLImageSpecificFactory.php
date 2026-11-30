<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLImageSpecificFactory extends \java\lang\Object_ {
    public $imageFactory = null;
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
        $this->imageFactory = \org\allbinary\image\opengles\OpenGLImageFactory::$NULL_OPENGL_IMAGE_FACTORY;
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
    public function setImageFactory_1($imageFactory) {
        $this->imageFactory = $imageFactory;
        \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Selected Image Factory: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($this->imageFactory))->toString_0(), $this, 'setImageFactory');
    }
    public function getImageFactory_0() {
        return $this->imageFactory;
    }
}

\org\allbinary\image\opengles\OpenGLImageSpecificFactory::jclinit();

