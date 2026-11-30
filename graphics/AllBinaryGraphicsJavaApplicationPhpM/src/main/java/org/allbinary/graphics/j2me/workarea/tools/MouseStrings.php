<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\tools;

class MouseStrings extends \java\lang\Object_ {
    public $MOUSE_PRESSED = null;
    public $MOUSE_RELEASED = null;
    public $MOUSE_CLICKED = null;
    public $MOUSE_DRAGGED = null;
    public $MOUSE_MOVED = null;
    public $MOUSE_PRESSED_LABEL = null;
    public $MOUSE_RELEASED_LABEL = null;
    public $MOUSE_CLICKED_LABEL = null;
    public $MOUSE_DRAGGED_LABEL = null;
    public $MOUSE_MOVED_LABEL = null;
    public static $jci_MouseStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MouseStrings) {
            return;
        }
        self::$jci_MouseStrings = true;
        self::$instance = (new \org\allbinary\graphics\j2me\workarea\tools\MouseStrings())->jinit_MouseStrings_0();
    }

    public function initFields_MouseStrings() {
        $this->MOUSE_PRESSED = 'mousePressed';
        $this->MOUSE_RELEASED = 'mouseReleased';
        $this->MOUSE_CLICKED = 'mouseClicked';
        $this->MOUSE_DRAGGED = 'mouseDragged';
        $this->MOUSE_MOVED = 'mouseMoved';
        $this->MOUSE_PRESSED_LABEL = ('MousePressed' . \JR::s(\org\allbinary\string\CommonSeps::getInstance_0()->COLON_SEP));
        $this->MOUSE_RELEASED_LABEL = ('MouseReleased' . \JR::s(\org\allbinary\string\CommonSeps::getInstance_0()->COLON_SEP));
        $this->MOUSE_CLICKED_LABEL = ('MouseClicked' . \JR::s(\org\allbinary\string\CommonSeps::getInstance_0()->COLON_SEP));
        $this->MOUSE_DRAGGED_LABEL = ('MouseDragged' . \JR::s(\org\allbinary\string\CommonSeps::getInstance_0()->COLON_SEP));
        $this->MOUSE_MOVED_LABEL = ('MouseMoved' . \JR::s(\org\allbinary\string\CommonSeps::getInstance_0()->COLON_SEP));
        return $this;
    }

    public function jinit_MouseStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_MouseStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\j2me\workarea\tools\MouseStrings::jclinit();

