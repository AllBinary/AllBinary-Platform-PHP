<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable;

class CanvasStrings extends \java\lang\Object_ {
    public $CONSTRUCTOR = null;
    public $PAUSE = null;
    public $UN_PAUSE = null;
    public $SET_FULL_SCREEN_MODE = null;
    public $SIZE_CHANGED = null;
    public $SCALED_IMAGES = null;
    public $PAINT = null;
    public $ON_DISPLAY_CHANGE_EVENT = null;
    public $UPDATE_MEASUREMENT = null;
    public $FD_WIDTH = null;
    public $FD_HEIGHT = null;
    public $EMPTY_CHILD_NAME_LIST = null;
    public $ABOUT = null;
    public $OPTIONS = null;
    public $FONT_ATLAS = null;
    public $OBJ_MODEL = null;
    public $MD2_MODEL = null;
    public $_PNG = null;
    public static $jci_CanvasStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CanvasStrings) {
            return;
        }
        self::$jci_CanvasStrings = true;
        self::$instance = (new \org\allbinary\graphics\displayable\CanvasStrings())->jinit_CanvasStrings_0();
    }

    public function initFields_CanvasStrings() {
        $this->CONSTRUCTOR = 'MyCanvas::MyCanvas';
        $this->PAUSE = 'MyCanvas::pause';
        $this->UN_PAUSE = 'MyCanvas::unPause';
        $this->SET_FULL_SCREEN_MODE = 'setFullScreenMode';
        $this->SIZE_CHANGED = 'sizeChanged';
        $this->SCALED_IMAGES = 'scaledImages';
        $this->PAINT = 'paint';
        $this->ON_DISPLAY_CHANGE_EVENT = 'onDisplayChangeEvent';
        $this->UPDATE_MEASUREMENT = 'updateMeasurement';
        $this->FD_WIDTH = ' font/display width: ';
        $this->FD_HEIGHT = ' font/display height: ';
        $this->EMPTY_CHILD_NAME_LIST = \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
        $this->ABOUT = 'About';
        $this->OPTIONS = 'Options';
        $this->FONT_ATLAS = '/font.png';
        $this->OBJ_MODEL = '_obj';
        $this->MD2_MODEL = '_md2';
        $this->_PNG = '.png';
        return $this;
    }

    public function jinit_CanvasStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_CanvasStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\displayable\CanvasStrings::jclinit();

