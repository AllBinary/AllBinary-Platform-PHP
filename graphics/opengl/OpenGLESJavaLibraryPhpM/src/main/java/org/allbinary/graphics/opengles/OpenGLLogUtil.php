<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OpenGLLogUtil extends \java\lang\Object_ {
    public $MAX_TEXTURE = null;
    public $LOG_ERROR = null;
    public $IMAGE = null;
    public static $jci_OpenGLLogUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLLogUtil) {
            return;
        }
        self::$jci_OpenGLLogUtil = true;
        self::$instance = (new \org\allbinary\graphics\opengles\OpenGLLogUtil())->jinit_OpenGLLogUtil_0();
    }

    public function initFields_OpenGLLogUtil() {
        $this->MAX_TEXTURE = ' Max Texture Size: ';
        $this->LOG_ERROR = 'logError';
        $this->IMAGE = ' Image: ';
        return $this;
    }

    public function jinit_OpenGLLogUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLLogUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function logError_1($gl) {
        $error = $gl->glGetError_0();
        if (($error != \javax\microedition\khronos\opengles\GL10_jstatics::$GL_NO_ERROR)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(\org\allbinary\image\opengles\OpenGLStrings::getInstance_0()->GL_ERROR_LABEL);
            $stringBuffer->appendint_1($error);
            if (($error == 1281)) {
                $stringBuffer->append_1($this->MAX_TEXTURE);
                $maxTextureSize = \JR::newArray(1, 0);
                $gl->glGetIntegerv_3(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_MAX_TEXTURE_SIZE, $maxTextureSize, 0);
                $stringBuffer->appendint_1($maxTextureSize[0]);
            }
            if (($error == 1280)) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3($stringBuffer->toString_0(), $this, \org\allbinary\image\opengles\OpenGLStrings::getInstance_0()->SET);
            } else {
                \org\allbinary\logic\communication\log\ForcedLogUtil::log_2($stringBuffer->toString_0(), $this);
            }
        }
    }
    public function logError_2($gl, $image) {
        $error = $gl->glGetError_0();
        if (($error != \javax\microedition\khronos\opengles\GL10_jstatics::$GL_NO_ERROR)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(\org\allbinary\image\opengles\OpenGLStrings::getInstance_0()->GL_ERROR_LABEL);
            $stringBuffer->appendint_1($error);
            if (($error == 1281)) {
                $stringBuffer->append_1($this->MAX_TEXTURE);
                $maxTextureSize = \JR::newArray(1, 0);
                $gl->glGetIntegerv_3(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_MAX_TEXTURE_SIZE, $maxTextureSize, 0);
                $stringBuffer->appendint_1($maxTextureSize[0]);
            }
            $stringBuffer->append_1($this->IMAGE);
            $stringBuffer->append_1($image->toString_0());
            \org\allbinary\logic\communication\log\PreLogUtil::put_3($stringBuffer->toString_0(), $this, $this->LOG_ERROR);
        }
    }
}

\org\allbinary\graphics\opengles\OpenGLLogUtil::jclinit();

