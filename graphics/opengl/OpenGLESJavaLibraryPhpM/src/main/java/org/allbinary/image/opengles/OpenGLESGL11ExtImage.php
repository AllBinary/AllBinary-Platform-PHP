<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESGL11ExtImage extends \org\allbinary\image\opengles\OpenGLESImage {
    public $logUtil = null;
    public $a = 0;
    public $rectangle = null;
    public static $jci_OpenGLESGL11ExtImage = false;

    public static function jclinit() {
        if (self::$jci_OpenGLESGL11ExtImage) {
            return;
        }
        self::$jci_OpenGLESGL11ExtImage = true;
    }

    public function initFields_OpenGLESGL11ExtImage() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OpenGLESGL11ExtImage_3($image, $bitmapFactory, $textureFactory) {
        $this->jinit_OpenGLESImage_3($image, $bitmapFactory, $textureFactory);
        $this->initFields_OpenGLESGL11ExtImage();
        $this->onDisplayChangeEvent_1(\org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0()->displayChangeEvent);
        $this->rectangle = \JR::arr([0, $this->getHeight_0(), $this->getWidth_0(), \JR::i32(-$this->getHeight_0())]);
        return $this;
    }
    public function onDisplayChangeEvent_1($displayChangeEvent) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'onResize');
            $this->a = \JR::i32(\org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0()->getLastHeight_0() - $this->getHeight_0());
        } catch (\Throwable $jxN76030) {
            $jcN76030 = \JR::caught($jxN76030);
            if (($jcN76030 instanceof \java\lang\Exception)) {
                $e = $jcN76030;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'onResize', $e);
            } else {
                throw $jxN76030;
            }
        }
    }
    public function set_1($gl) {
        $this->onDisplayChangeEvent_1(\org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0()->displayChangeEvent);
        $gl11 = $gl;
        if (parent::initTexture_1($gl11)) {
            $this->textureFactory->load_6($gl11, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D, 0, $this, 0, true);
            $gl11->glTexParameteriv_4(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D, \javax\microedition\khronos\opengles\GL11Ext_jstatics::$GL_TEXTURE_CROP_RECT_OES, $this->rectangle, 0);
            $gl11->glDisable_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D);
            \org\allbinary\graphics\opengles\OpenGLLogUtil::getInstance_0()->logError_2($gl11, $this);
        }
    }
    public function draw_4($gl, $x, $y, $z) {
        $gl->glEnable_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D);
        $gl->glBindTexture_2(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D, $this->openGLESImageProperties->textureID);
        $gl11Ext = $gl;
        $gl11Ext->glDrawTexfOES_5(\JR::f32($x), \JR::f32((\JR::i32($this->a - $y))), \JR::f32($z), \JR::f32($this->getWidth_0()), \JR::f32($this->getHeight_0()));
        $gl->glDisable_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D);
    }
}

\org\allbinary\image\opengles\OpenGLESGL11ExtImage::jclinit();

