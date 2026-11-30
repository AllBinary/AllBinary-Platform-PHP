<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\renderer;

class RendererStrings extends \java\lang\Object_ {
    public $ON_SURFACE_CREATED = null;
    public $ON_SURFACE_CHANGED = null;
    public $ON_DRAW_FRAME = null;
    public $ON_DRAW_FRAME_THREED = null;
    public $ON_DRAW_FRAME_2D = null;
    public static $jci_RendererStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RendererStrings) {
            return;
        }
        self::$jci_RendererStrings = true;
        self::$instance = (new \org\allbinary\graphics\opengles\renderer\RendererStrings())->jinit_RendererStrings_0();
    }

    public function initFields_RendererStrings() {
        $this->ON_SURFACE_CREATED = 'onSurfaceCreated';
        $this->ON_SURFACE_CHANGED = 'onSurfaceChanged';
        $this->ON_DRAW_FRAME = 'onDrawFrame';
        $this->ON_DRAW_FRAME_THREED = 'onDrawFrameThreed';
        $this->ON_DRAW_FRAME_2D = 'onDrawFrame2d';
        return $this;
    }

    public function jinit_RendererStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_RendererStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\opengles\renderer\RendererStrings::jclinit();

