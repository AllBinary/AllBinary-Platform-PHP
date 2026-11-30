<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESDeviceImageTranslate extends \org\allbinary\image\opengles\OpenGLESImageTranslate {
    public $translateX = 0.0;
    public $translateY = 0.0;
    public $translateX2 = 0.0;
    public $translateY2 = 0.0;
    public static $jci_OpenGLESDeviceImageTranslate = false;

    public static function jclinit() {
        if (self::$jci_OpenGLESDeviceImageTranslate) {
            return;
        }
        self::$jci_OpenGLESDeviceImageTranslate = true;
    }

    public function initFields_OpenGLESDeviceImageTranslate() {
        $this->translateX = \JR::f32(0.0);
        $this->translateY = \JR::f32(0.0);
        $this->translateX2 = \JR::f32(0.0);
        $this->translateY2 = \JR::f32(0.0);
        return $this;
    }

    public function jinit_OpenGLESDeviceImageTranslate_0() {
        $this->jinit_OpenGLESImageTranslate_0();
        $this->initFields_OpenGLESDeviceImageTranslate();
        return $this;
    }
    public function translate_4($gl, $openGLESImage, $x, $y) {
        $openGLESImage->imageProcessor->translate_3($gl, \JR::f32($this->translateX + (\JR::f32($openGLESImage->openGLESImageProperties->scaleX * $x))), \JR::f32($this->translateY + (\JR::f32($openGLESImage->openGLESImageProperties->scaleY * $y))));
    }
    public function translate2_2($gl, $openGLESImage) {
        $openGLESImage->imageProcessor->translate_3($gl, $this->translateX2, $this->translateY2);
    }
}

\org\allbinary\image\opengles\OpenGLESDeviceImageTranslate::jclinit();

