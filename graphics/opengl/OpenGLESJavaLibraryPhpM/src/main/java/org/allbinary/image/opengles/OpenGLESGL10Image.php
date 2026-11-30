<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESGL10Image extends \org\allbinary\image\opengles\OpenGLESImage {
    public $textureVertexFloatBuffer = null;
    public $realOpenGLESImageDraw = null;
    public $openGLESImageDraw = null;
    public static $jci_OpenGLESGL10Image = false;

    public static function jclinit() {
        if (self::$jci_OpenGLESGL10Image) {
            return;
        }
        self::$jci_OpenGLESGL10Image = true;
    }

    public function initFields_OpenGLESGL10Image() {
        $this->textureVertexFloatBuffer = \java\nio\ByteBuffer::allocateDirect_1(\JR::i32(\JR::i32(4 * 4) * 2))->order_1(\java\nio\ByteOrder::nativeOrder_0())->asFloatBuffer_0();
        $this->realOpenGLESImageDraw = (new \org\allbinary\image\opengles\OpenGLESGL10Image_OpenGLESGL10Image_Anon_realOpenGLESImageDraw_1())->jinit_OpenGLESGL10Image_OpenGLESGL10Image_Anon_realOpenGLESImageDraw_1_1($this);
        $this->openGLESImageDraw = \org\allbinary\image\opengles\OpenGLESImageDraw::getInstance_0();
        return $this;
    }
    public function jinit_OpenGLESGL10Image_3($image, $bitmapFactory, $textureFactory) {
        $this->jinit_OpenGLESImage_3($image, $bitmapFactory, $textureFactory);
        $this->initFields_OpenGLESGL10Image();
        $this->initVertices_0();
        return $this;
    }
    public function initVertices_0() {
        $this->textureVertexFloatBuffer->put_1(\JR::f32(0.0));
        $this->textureVertexFloatBuffer->put_1(\JR::f32(1.0));
        $this->textureVertexFloatBuffer->put_1(\JR::f32(1.0));
        $this->textureVertexFloatBuffer->put_1(\JR::f32(1.0));
        $this->textureVertexFloatBuffer->put_1(\JR::f32(0.0));
        $this->textureVertexFloatBuffer->put_1(\JR::f32(0.0));
        $this->textureVertexFloatBuffer->put_1(\JR::f32(1.0));
        $this->textureVertexFloatBuffer->put_1(\JR::f32(0.0));
        $this->textureVertexFloatBuffer->rewind_0();
    }
    public function set_1($gl) {
        $gl10 = $gl;
        if (parent::initTexture_1($gl10)) {
            $this->textureFactory->load_6($gl10, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D, 0, $this, 0, true);
            $gl10->glDisable_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D);
            $this->openGLESImageDraw = $this->realOpenGLESImageDraw;
            \org\allbinary\graphics\opengles\OpenGLLogUtil::getInstance_0()->logError_2($gl10, $this);
        }
    }
    public function drawRegion_9($gl, $viewHeight, $x_src, $y_src, $width, $height, $x, $y, $z) {
        $this->openGLESImageDraw->drawRegion_9($gl, $viewHeight, $x_src, $y_src, $width, $height, $x, $y, $z);
    }
    public function draw_4($gl, $x, $y, $z) {
        $this->openGLESImageDraw->draw_4($gl, $x, $y, $z);
    }
}

class OpenGLESGL10Image_OpenGLESGL10Image_Anon_realOpenGLESImageDraw_1 extends \org\allbinary\image\opengles\OpenGLESImageDraw {
    public $jouter = null;
    public $glUtil = null;
    public $displayInfoSingleton = null;
    public $textureVertexFloatBuffer = null;
    public $regionTextureRectangleFloatArray = null;
    public $regionTextureVertexFloatBuffer = null;
    public $regionRectangleFloatArray = null;
    public $regionRectangleVertexFloatBuffer = null;
    public $openGLESImageProperties = null;
    public static $jci_OpenGLESGL10Image_OpenGLESGL10Image_Anon_realOpenGLESImageDraw_1 = false;

    public static function jclinit() {
        if (self::$jci_OpenGLESGL10Image_OpenGLESGL10Image_Anon_realOpenGLESImageDraw_1) {
            return;
        }
        self::$jci_OpenGLESGL10Image_OpenGLESGL10Image_Anon_realOpenGLESImageDraw_1 = true;
    }

    public function initFields_OpenGLESGL10Image_OpenGLESGL10Image_Anon_realOpenGLESImageDraw_1() {
        return $this;
    }
        public function jinit_OpenGLESGL10Image_OpenGLESGL10Image_Anon_realOpenGLESImageDraw_1_1($jouter) {
            $this->jinit_OpenGLESImageDraw_0();
            $this->initFields_OpenGLESGL10Image_OpenGLESGL10Image_Anon_realOpenGLESImageDraw_1();
            $this->jouter = $jouter;
            $this->glUtil = \org\allbinary\opengles\GLUtil::getInstance_0();
            $this->displayInfoSingleton = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
            $this->textureVertexFloatBuffer = $jouter->textureVertexFloatBuffer;
            $this->regionTextureRectangleFloatArray = \JR::newArray(8, 0.0);
            $this->regionTextureVertexFloatBuffer = \java\nio\ByteBuffer::allocateDirect_1(\JR::i32(\JR::i32(4 * 4) * 2))->order_1(\java\nio\ByteOrder::nativeOrder_0())->asFloatBuffer_0();
            $this->regionRectangleFloatArray = \JR::arr([\JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0)]);
            $this->regionRectangleVertexFloatBuffer = \java\nio\ByteBuffer::allocateDirect_1(\JR::i32(\JR::i32(4 * 4) * 3))->order_1(\java\nio\ByteOrder::nativeOrder_0())->asFloatBuffer_0();
            $this->openGLESImageProperties = $jouter->openGLESImageProperties;
            return $this;
        }
        public function drawRegion_9($gl, $viewHeight, $x_src, $y_src, $width, $height, $x, $y, $z) {
            $imageWidth = $this->jouter->getWidth_0();
            $imageHeight = $this->jouter->getHeight_0();
            $this->regionRectangleFloatArray[7] = \JR::f32($viewHeight);
            $this->regionRectangleFloatArray[1] = \JR::f32($this->regionRectangleFloatArray[7] - $height);
            $this->regionRectangleFloatArray[3] = $width;
            $this->regionRectangleFloatArray[4] = $this->regionRectangleFloatArray[1];
            $this->regionRectangleFloatArray[9] = $this->regionRectangleFloatArray[3];
            $this->regionRectangleFloatArray[10] = $this->regionRectangleFloatArray[7];
            $this->regionTextureRectangleFloatArray[0] = \JR::f32(\JR::ddiv($x_src, \JR::f32($imageWidth)));
            $this->regionTextureRectangleFloatArray[1] = \JR::f32(\JR::ddiv((\JR::f32($y_src + $height)), \JR::f32($imageHeight)));
            $this->regionTextureRectangleFloatArray[2] = \JR::f32(\JR::ddiv((\JR::f32($x_src + $width)), \JR::f32($imageWidth)));
            $this->regionTextureRectangleFloatArray[3] = $this->regionTextureRectangleFloatArray[1];
            $this->regionTextureRectangleFloatArray[4] = $this->regionTextureRectangleFloatArray[0];
            $this->regionTextureRectangleFloatArray[5] = \JR::f32(\JR::ddiv($y_src, \JR::f32($imageHeight)));
            $this->regionTextureRectangleFloatArray[6] = $this->regionTextureRectangleFloatArray[2];
            $this->regionTextureRectangleFloatArray[7] = $this->regionTextureRectangleFloatArray[5];
            $u_center = \JR::f32(\JR::ddiv((\JR::f32($this->regionTextureRectangleFloatArray[0] + $this->regionTextureRectangleFloatArray[2])), \JR::f32(2.0)));
            $v_center = \JR::f32(\JR::ddiv((\JR::f32($this->regionTextureRectangleFloatArray[5] + $this->regionTextureRectangleFloatArray[1])), \JR::f32(2.0)));
            $this->glUtil->rotateUVs_4($this->regionTextureRectangleFloatArray, \JR::f32(\JR::i32(-$this->openGLESImageProperties->angle)), $u_center, $v_center);
            $gl->glPushMatrix_0();
            $imageProcessor = $this->jouter->imageProcessor;
            $this->jouter->openGLESImageTranslate->translate_4($gl, $this->jouter, \JR::f32($x), \JR::f32(\JR::i32(-$y)));
            $imageProcessor->scale_3($gl, $this->openGLESImageProperties->scaleX, $this->openGLESImageProperties->scaleY);
            $imageProcessor->colorMask_5($gl, $this->openGLESImageProperties->redf, $this->openGLESImageProperties->greenf, $this->openGLESImageProperties->bluef, $this->openGLESImageProperties->alphaf);
            $this->jouter->openGLESImageTranslate->translate2_2($gl, $this->jouter);
            $this->regionRectangleVertexFloatBuffer->put_1($this->regionRectangleFloatArray);
            $this->glUtil->position_2($this->regionRectangleVertexFloatBuffer, 0);
            $gl->glVertexPointer_4(3, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_FLOAT, 0, $this->regionRectangleVertexFloatBuffer);
            $gl->glEnableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_VERTEX_ARRAY);
            $gl->glEnable_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D);
            $gl->glBindTexture_2(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D, $this->openGLESImageProperties->textureID);
            $gl->glEnableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_COORD_ARRAY);
            $this->regionTextureVertexFloatBuffer->put_1($this->regionTextureRectangleFloatArray);
            $this->glUtil->position_2($this->regionTextureVertexFloatBuffer, 0);
            $gl->glTexCoordPointer_4(2, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_FLOAT, 0, $this->regionTextureVertexFloatBuffer);
            $gl->glDrawArrays_3(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TRIANGLE_STRIP, 0, 4);
            $gl->glDisableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_VERTEX_ARRAY);
            $gl->glDisableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_COORD_ARRAY);
            $gl->glDisable_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D);
            $gl->glPopMatrix_0();
        }
        public function draw_4($gl, $x, $y, $z) {
            $width = $this->jouter->getWidth_0();
            $height = $this->jouter->getHeight_0();
            $this->regionRectangleFloatArray[7] = \JR::f32($this->displayInfoSingleton->getLastHeight_0());
            $this->regionRectangleFloatArray[1] = \JR::f32($this->regionRectangleFloatArray[7] - \JR::f32($height));
            $this->regionRectangleFloatArray[3] = \JR::f32($width);
            $this->regionRectangleFloatArray[4] = $this->regionRectangleFloatArray[1];
            $this->regionRectangleFloatArray[9] = $this->regionRectangleFloatArray[3];
            $this->regionRectangleFloatArray[10] = $this->regionRectangleFloatArray[7];
            $this->regionTextureRectangleFloatArray[0] = \JR::f32(0.0);
            $this->regionTextureRectangleFloatArray[1] = \JR::f32(1.0);
            $this->regionTextureRectangleFloatArray[2] = \JR::f32(1.0);
            $this->regionTextureRectangleFloatArray[3] = \JR::f32(1.0);
            $this->regionTextureRectangleFloatArray[4] = \JR::f32(0.0);
            $this->regionTextureRectangleFloatArray[5] = \JR::f32(0.0);
            $this->regionTextureRectangleFloatArray[6] = \JR::f32(1.0);
            $this->regionTextureRectangleFloatArray[7] = \JR::f32(0.0);
            $gl->glPushMatrix_0();
            $this->jouter->openGLESImageTranslate->translate_4($gl, $this->jouter, \JR::f32($x), \JR::f32(\JR::i32(-$y)));
            $imageProcessor = $this->jouter->imageProcessor;
            $imageProcessor->scale_3($gl, $this->openGLESImageProperties->scaleX, $this->openGLESImageProperties->scaleY);
            $imageProcessor->colorMask_5($gl, $this->openGLESImageProperties->redf, $this->openGLESImageProperties->greenf, $this->openGLESImageProperties->bluef, $this->openGLESImageProperties->alphaf);
            $this->jouter->openGLESImageTranslate->translate2_2($gl, $this->jouter);
            $this->regionRectangleVertexFloatBuffer->put_1($this->regionRectangleFloatArray);
            $this->glUtil->position_2($this->regionRectangleVertexFloatBuffer, 0);
            $gl->glVertexPointer_4(3, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_FLOAT, 0, $this->regionRectangleVertexFloatBuffer);
            $gl->glEnableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_VERTEX_ARRAY);
            $gl->glEnable_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D);
            $gl->glBindTexture_2(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D, $this->openGLESImageProperties->textureID);
            $gl->glEnableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_COORD_ARRAY);
            $this->glUtil->rotateUVs_4($this->regionTextureRectangleFloatArray, \JR::f32(\JR::i32(-$this->openGLESImageProperties->angle)), \JR::f32(0.5), \JR::f32(0.5));
            $this->glUtil->position_2($this->textureVertexFloatBuffer, 0);
            $this->textureVertexFloatBuffer->put_1($this->regionTextureRectangleFloatArray);
            $this->glUtil->position_2($this->textureVertexFloatBuffer, 0);
            $gl->glTexCoordPointer_4(2, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_FLOAT, 0, $this->textureVertexFloatBuffer);
            $gl->glDrawArrays_3(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TRIANGLE_STRIP, 0, 4);
            $gl->glDisableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_VERTEX_ARRAY);
            $gl->glDisableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_COORD_ARRAY);
            $gl->glDisable_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D);
            $gl->glPopMatrix_0();
        }
}

\org\allbinary\image\opengles\OpenGLESGL10Image::jclinit();
\org\allbinary\image\opengles\OpenGLESGL10Image_OpenGLESGL10Image_Anon_realOpenGLESImageDraw_1::jclinit();

