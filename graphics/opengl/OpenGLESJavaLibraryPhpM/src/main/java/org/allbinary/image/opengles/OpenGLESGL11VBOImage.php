<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESGL11VBOImage extends \org\allbinary\image\opengles\OpenGLESImage {
    public $glUtil = null;
    public $textureVertexFloatBuffer = null;
    public $regionRectangleFloatArray = null;
    public $regionRectangleVertexFloatBuffer = null;
    public $regionTextureRectangleFloatArray = null;
    public $regionTextureVertexFloatBuffer = null;
    public static $jci_OpenGLESGL11VBOImage = false;

    public static function jclinit() {
        if (self::$jci_OpenGLESGL11VBOImage) {
            return;
        }
        self::$jci_OpenGLESGL11VBOImage = true;
    }

    public function initFields_OpenGLESGL11VBOImage() {
        $this->glUtil = \org\allbinary\opengles\GLUtil::getInstance_0();
        $this->textureVertexFloatBuffer = \java\nio\ByteBuffer::allocateDirect_1(\JR::i32(\JR::i32(4 * 4) * 2))->order_1(\java\nio\ByteOrder::nativeOrder_0())->asFloatBuffer_0();
        $this->regionRectangleFloatArray = \JR::arr([\JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0), \JR::f32(0.0)]);
        $this->regionRectangleVertexFloatBuffer = \java\nio\ByteBuffer::allocateDirect_1(\JR::i32(\JR::i32(4 * 4) * 3))->order_1(\java\nio\ByteOrder::nativeOrder_0())->asFloatBuffer_0();
        $this->regionTextureRectangleFloatArray = \JR::newArray(8, 0.0);
        $this->regionTextureVertexFloatBuffer = \java\nio\ByteBuffer::allocateDirect_1(\JR::i32(\JR::i32(4 * 4) * 2))->order_1(\java\nio\ByteOrder::nativeOrder_0())->asFloatBuffer_0();
        return $this;
    }
    public function jinit_OpenGLESGL11VBOImage_3($image, $bitmapFactory, $textureFactory) {
        $this->jinit_OpenGLESImage_3($image, $bitmapFactory, $textureFactory);
        $this->initFields_OpenGLESGL11VBOImage();
        $this->initVertices_0();
        $this->regionRectangleVertexFloatBuffer->put_1(\java\nio\FloatBuffer::wrap_1($this->regionRectangleFloatArray));
        $this->regionTextureVertexFloatBuffer->put_1(\java\nio\FloatBuffer::wrap_1($this->regionTextureRectangleFloatArray));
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
            \org\allbinary\graphics\opengles\OpenGLLogUtil::getInstance_0()->logError_2($gl10, $this);
        }
    }
    public function drawRegion_9($gl, $viewHeight, $x_src, $y_src, $width, $height, $x, $y, $z) {
        $this->regionRectangleFloatArray[0] = \JR::f32($x);
        $this->regionRectangleFloatArray[7] = \JR::f32(\JR::i32($viewHeight - $y));
        $this->regionRectangleFloatArray[1] = \JR::f32($this->regionRectangleFloatArray[7] - $height);
        $this->regionRectangleFloatArray[3] = \JR::f32(\JR::f32($x) + $width);
        $this->regionRectangleFloatArray[4] = $this->regionRectangleFloatArray[1];
        $this->regionRectangleFloatArray[6] = \JR::f32($x);
        $this->regionRectangleFloatArray[9] = $this->regionRectangleFloatArray[3];
        $this->regionRectangleFloatArray[10] = $this->regionRectangleFloatArray[7];
        $this->regionTextureRectangleFloatArray[0] = \JR::f32(\JR::ddiv($x_src, \JR::f32($this->getWidth_0())));
        $this->regionTextureRectangleFloatArray[1] = \JR::f32(\JR::ddiv((\JR::f32($y_src + $height)), \JR::f32($this->getHeight_0())));
        $this->regionTextureRectangleFloatArray[2] = \JR::f32(\JR::ddiv((\JR::f32($x_src + $width)), \JR::f32($this->getWidth_0())));
        $this->regionTextureRectangleFloatArray[3] = $this->regionTextureRectangleFloatArray[1];
        $this->regionTextureRectangleFloatArray[4] = $this->regionTextureRectangleFloatArray[0];
        $this->regionTextureRectangleFloatArray[5] = \JR::f32(\JR::ddiv($y_src, \JR::f32($this->getHeight_0())));
        $this->regionTextureRectangleFloatArray[6] = $this->regionTextureRectangleFloatArray[2];
        $this->regionTextureRectangleFloatArray[7] = $this->regionTextureRectangleFloatArray[5];
        $this->glUtil->position_2($this->regionRectangleVertexFloatBuffer, 0);
        $gl->glVertexPointer_4(3, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_FLOAT, 0, $this->regionRectangleVertexFloatBuffer);
        $gl->glEnableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_VERTEX_ARRAY);
        $gl->glEnable_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D);
        $gl->glBindTexture_2(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D, $this->openGLESImageProperties->textureID);
        $gl->glEnableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_COORD_ARRAY);
        $this->glUtil->position_2($this->regionTextureVertexFloatBuffer, 0);
        $gl->glTexCoordPointer_4(2, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_FLOAT, 0, $this->regionTextureVertexFloatBuffer);
        $gl->glDrawArrays_3(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TRIANGLE_STRIP, 0, 4);
        $gl->glDisableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_VERTEX_ARRAY);
        $gl->glDisableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_COORD_ARRAY);
        $gl->glDisable_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D);
    }
    public function draw_4($gl, $x, $y, $z) {
        $this->regionRectangleFloatArray[0] = \JR::f32($x);
        $this->regionRectangleFloatArray[7] = \JR::f32((\JR::i32(\org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0()->getLastHeight_0() - $y)));
        $this->regionRectangleFloatArray[1] = \JR::f32($this->regionRectangleFloatArray[7] - \JR::f32($this->getHeight_0()));
        $this->regionRectangleFloatArray[3] = \JR::f32((\JR::i32($x + $this->getWidth_0())));
        $this->regionRectangleFloatArray[4] = $this->regionRectangleFloatArray[1];
        $this->regionRectangleFloatArray[6] = \JR::f32($x);
        $this->regionRectangleFloatArray[9] = $this->regionRectangleFloatArray[3];
        $this->regionRectangleFloatArray[10] = $this->regionRectangleFloatArray[7];
        $this->glUtil->position_2($this->regionRectangleVertexFloatBuffer, 0);
        $gl->glVertexPointer_4(3, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_FLOAT, 0, $this->regionRectangleVertexFloatBuffer);
        $gl->glEnableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_VERTEX_ARRAY);
        $gl->glEnable_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D);
        $gl->glBindTexture_2(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D, $this->openGLESImageProperties->textureID);
        $gl->glEnableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_COORD_ARRAY);
        $this->glUtil->position_2($this->textureVertexFloatBuffer, 0);
        $gl->glTexCoordPointer_4(2, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_FLOAT, 0, $this->textureVertexFloatBuffer);
        $gl->glDrawArrays_3(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TRIANGLE_STRIP, 0, 4);
        $gl->glDisableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_VERTEX_ARRAY);
        $gl->glDisableClientState_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_COORD_ARRAY);
        $gl->glDisable_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D);
    }
}

\org\allbinary\image\opengles\OpenGLESGL11VBOImage::jclinit();

