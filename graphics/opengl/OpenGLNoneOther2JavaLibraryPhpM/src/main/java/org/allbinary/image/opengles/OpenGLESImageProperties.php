<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESImageProperties extends \java\lang\Object_ {
    public $textureID = 0;
    public $scaleX = 0.0;
    public $scaleY = 0.0;
    public $scaleX2 = 0.0;
    public $scaleY2 = 0.0;
    public $angle = 0;
    public $redf = 0.0;
    public $greenf = 0.0;
    public $bluef = 0.0;
    public $alphaf = 0.0;
    public static $jci_OpenGLESImageProperties = false;

    public static function jclinit() {
        if (self::$jci_OpenGLESImageProperties) {
            return;
        }
        self::$jci_OpenGLESImageProperties = true;
    }

    public function initFields_OpenGLESImageProperties() {
        $this->textureID = -1;
        $this->scaleX = \JR::f32(1.0);
        $this->scaleY = \JR::f32(1.0);
        $this->scaleX2 = \JR::f32(1.0);
        $this->scaleY2 = \JR::f32(1.0);
        $this->redf = \JR::f32(1.0);
        $this->greenf = \JR::f32(1.0);
        $this->bluef = \JR::f32(1.0);
        $this->alphaf = \JR::f32(1.0);
        return $this;
    }

    public function jinit_OpenGLESImageProperties_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLESImageProperties();
        return $this;
    }
}

\org\allbinary\image\opengles\OpenGLESImageProperties::jclinit();

