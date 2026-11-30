<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class AndroidAPI12KeyFactory extends \org\allbinary\game\input\AndroidAPI9KeyFactory {
    public static $jci_AndroidAPI12KeyFactory = false;
    public static $instance12 = null;

    public static function jclinit() {
        if (self::$jci_AndroidAPI12KeyFactory) {
            return;
        }
        self::$jci_AndroidAPI12KeyFactory = true;
        self::$instance12 = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_AndroidAPI12KeyFactory() {
        return $this;
    }
    public static function getAPI12Instance_0() {
        if ((\JR::same(self::$instance12, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance12 = (new \org\allbinary\game\input\AndroidAPI12KeyFactory())->jinit_AndroidAPI12KeyFactory_0();
        }
        return self::$instance12;
    }
    public function jinit_AndroidAPI12KeyFactory_0() {
        $this->jinit_AndroidAPI9KeyFactory_0();
        $this->initFields_AndroidAPI12KeyFactory();
        $this->KEYCODE_BUTTON_1 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_1, 'BUTTON 1');
        $this->KEYCODE_BUTTON_10 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_10, 'BUTTON 10');
        $this->KEYCODE_BUTTON_11 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_11, 'BUTTON 11');
        $this->KEYCODE_BUTTON_12 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_12, 'BUTTON 12');
        $this->KEYCODE_BUTTON_13 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_13, 'BUTTON 13');
        $this->KEYCODE_BUTTON_14 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_14, 'BUTTON 14');
        $this->KEYCODE_BUTTON_15 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_15, 'BUTTON 15');
        $this->KEYCODE_BUTTON_16 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_16, 'BUTTON 16');
        $this->KEYCODE_BUTTON_2 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_2, 'BUTTON 2');
        $this->KEYCODE_BUTTON_3 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_3, 'BUTTON 3');
        $this->KEYCODE_BUTTON_4 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_4, 'BUTTON 4');
        $this->KEYCODE_BUTTON_5 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_5, 'BUTTON 5');
        $this->KEYCODE_BUTTON_6 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_6, 'BUTTON 6');
        $this->KEYCODE_BUTTON_7 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_7, 'BUTTON 7');
        $this->KEYCODE_BUTTON_8 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_8, 'BUTTON 8');
        $this->KEYCODE_BUTTON_9 = (new \org\allbinary\game\input\AndroidGameKey())->jinit_AndroidGameKey_2(\android\view\KeyEvent::$KEYCODE_BUTTON_9, 'BUTTON 9');
        return $this;
    }
}

\org\allbinary\game\input\AndroidAPI12KeyFactory::jclinit();

