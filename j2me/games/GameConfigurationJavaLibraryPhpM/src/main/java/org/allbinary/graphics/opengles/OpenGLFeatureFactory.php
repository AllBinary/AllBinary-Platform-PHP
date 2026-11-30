<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OpenGLFeatureFactory extends \java\lang\Object_ {
    public $OPENGL_OPTIONS = null;
    public $OPENGL = null;
    public $OPENGL_SURFACE_VIEW = null;
    public $OPENGL_2D = null;
    public $OPENGL_3D = null;
    public $OPENGL_2D_AND_3D = null;
    public $OPENGL_AUTO_SELECT = null;
    public $OPENGL_MINIMUM = null;
    public $OPENGL_AS_GAME_THREAD = null;
    public $OPENGL_AND_GAME_HAVE_DIFFERENT_THREADS = null;
    public $IMAGE_COLOR_DEPTH_4444 = null;
    public $IMAGE_COLOR_DEPTH_8888 = null;
    public $IMAGE_COLOR_DEPTH_565 = null;
    public $OPENGL_COLOR_DEPTH_4444 = null;
    public $OPENGL_COLOR_DEPTH_8888 = null;
    public $OPENGL_COLOR_DEPTH_565 = null;
    public $OPENGL_DRAW_TEXTURE = null;
    public $OPENGL_VERTEX_BUFFER_OBJECT = null;
    public $OPENGL_SIMPLE_OBJECT3D_PROCESSOR = null;
    public $OPENGL_COMPLEX_OBJECT3D_PROCESSOR = null;
    public $OPENGL_SIMPLE_TEXTURE_PROCESSOR = null;
    public $OPENGL_COMPLEX_TEXTURE_PROCESSOR = null;
    public static $jci_OpenGLFeatureFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLFeatureFactory) {
            return;
        }
        self::$jci_OpenGLFeatureFactory = true;
        self::$instance = (new \org\allbinary\graphics\opengles\OpenGLFeatureFactory())->jinit_OpenGLFeatureFactory_0();
    }

    public function initFields_OpenGLFeatureFactory() {
        $this->OPENGL_OPTIONS = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('OpenGL Options');
        $this->OPENGL = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('OpenGL');
        $this->OPENGL_SURFACE_VIEW = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('GLSurfaceView');
        $this->OPENGL_2D = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('OpenGL 2D');
        $this->OPENGL_3D = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('OpenGL 3D');
        $this->OPENGL_2D_AND_3D = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('OpenGL 2D/3D');
        $this->OPENGL_AUTO_SELECT = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('Auto Select');
        $this->OPENGL_MINIMUM = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('Minimum');
        $this->OPENGL_AS_GAME_THREAD = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('As game thread');
        $this->OPENGL_AND_GAME_HAVE_DIFFERENT_THREADS = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('As different threads');
        $this->IMAGE_COLOR_DEPTH_4444 = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('4444');
        $this->IMAGE_COLOR_DEPTH_8888 = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('8888');
        $this->IMAGE_COLOR_DEPTH_565 = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('565');
        $this->OPENGL_COLOR_DEPTH_4444 = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('4444');
        $this->OPENGL_COLOR_DEPTH_8888 = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('8888');
        $this->OPENGL_COLOR_DEPTH_565 = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('565');
        $this->OPENGL_DRAW_TEXTURE = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('GL_OES_draw_texture');
        $this->OPENGL_VERTEX_BUFFER_OBJECT = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('vertex_buffer_object');
        $this->OPENGL_SIMPLE_OBJECT3D_PROCESSOR = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('Simple Object3d Processor');
        $this->OPENGL_COMPLEX_OBJECT3D_PROCESSOR = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('Complex Object3d Processor');
        $this->OPENGL_SIMPLE_TEXTURE_PROCESSOR = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('Simple Texture Processor');
        $this->OPENGL_COMPLEX_TEXTURE_PROCESSOR = (new \org\allbinary\graphics\opengles\OpenGLFeature())->jinit_OpenGLFeature_1('Complex Texture Processor');
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_OpenGLFeatureFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLFeatureFactory();
        return $this;
    }
}

\org\allbinary\graphics\opengles\OpenGLFeatureFactory::jclinit();

