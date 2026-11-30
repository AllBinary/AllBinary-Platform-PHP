<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class AndroidAPI9KeyFactory extends \org\allbinary\game\input\AndroidKeyFactory {
    public static $jci_AndroidAPI9KeyFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AndroidAPI9KeyFactory) {
            return;
        }
        self::$jci_AndroidAPI9KeyFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_AndroidAPI9KeyFactory() {
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\input\AndroidAPI9KeyFactory())->jinit_AndroidAPI9KeyFactory_0();
        }
        return self::$instance;
    }
    public function jinit_AndroidAPI9KeyFactory_0() {
        $this->jinit_AndroidKeyFactory_0();
        $this->initFields_AndroidAPI9KeyFactory();
        $this->KEYCODE_BUTTON_L1 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_L1, 'BUTTON L1');
        $this->KEYCODE_BUTTON_R1 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_R1, 'BUTTON R1');
        $this->KEYCODE_BUTTON_THUMBR = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_THUMBR, 'BUTTON THUMBR');
        $this->KEYCODE_BUTTON_THUMBL = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_THUMBL, 'BUTTON THUMBL');
        $this->KEYCODE_BUTTON_START = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_START, 'BUTTON START');
        $this->KEYCODE_BUTTON_MODE = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_MODE, 'BUTTON MODE');
        $this->KEYCODE_BUTTON_B = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_B, 'BUTTON B');
        $this->KEYCODE_BUTTON_A = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_A, 'BUTTON A');
        $this->KEYCODE_BUTTON_X = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_X, 'BUTTON X');
        $this->KEYCODE_BUTTON_Y = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_Y, 'BUTTON Y');
        $this->KEYCODE_BUTTON_L2 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_L2, 'BUTTON L2');
        $this->KEYCODE_BUTTON_R2 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_R2, 'BUTTON R2');
        $this->KEYCODE_BUTTON_SELECT = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_SELECT, 'BUTTON SELECT');
        $this->KEYCODE_BUTTON_C = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_C, 'BUTTON C');
        $this->KEYCODE_BUTTON_Z = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_Z, 'BUTTON Z');
        return $this;
    }
}

\org\allbinary\game\input\AndroidAPI9KeyFactory::jclinit();

