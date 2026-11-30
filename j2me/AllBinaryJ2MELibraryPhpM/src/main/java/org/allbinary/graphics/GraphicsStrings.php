<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class GraphicsStrings extends \java\lang\Object_ {
    public $ANIMATION = null;
    public $ANGLE = null;
    public $MOVEMENT_ANGLE = null;
    public $ROTATION = null;
    public $OPACITY = null;
    public $HTML = null;
    public $WIDTH = null;
    public $HEIGHT = null;
    public static $jci_GraphicsStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GraphicsStrings) {
            return;
        }
        self::$jci_GraphicsStrings = true;
        self::$instance = (new \org\allbinary\graphics\GraphicsStrings())->jinit_GraphicsStrings_0();
    }

    public function initFields_GraphicsStrings() {
        $this->ANIMATION = 'animation';
        $this->ANGLE = 'angle';
        $this->MOVEMENT_ANGLE = 'movement_angle';
        $this->ROTATION = 'rotation';
        $this->OPACITY = 'opacity';
        $this->HTML = 'HTML';
        $this->WIDTH = 'width';
        $this->HEIGHT = 'height';
        return $this;
    }

    public function jinit_GraphicsStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_GraphicsStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\GraphicsStrings::jclinit();

