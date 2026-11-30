<?php
// Generated Code Do Not Modify
namespace org\allbinary\input;

class KeyUtil extends \java\lang\Object_ {
    public static $jci_KeyUtil = false;

    public static function jclinit() {
        if (self::$jci_KeyUtil) {
            return;
        }
        self::$jci_KeyUtil = true;
    }

    public function initFields_KeyUtil() {
        return $this;
    }
    public function jinit_KeyUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_KeyUtil();
        return $this;
    }
    public static function isNormallyDisplayed_1($keyCode) {
        switch ($keyCode) {
                case \java\awt\event\KeyEvent::$VK_SPACE:
                case \java\awt\event\KeyEvent::$VK_COMMA:
                case \java\awt\event\KeyEvent::$VK_MINUS:
                case \java\awt\event\KeyEvent::$VK_PERIOD:
                case \java\awt\event\KeyEvent::$VK_SLASH:
                case \java\awt\event\KeyEvent::$VK_0:
                case \java\awt\event\KeyEvent::$VK_1:
                case \java\awt\event\KeyEvent::$VK_2:
                case \java\awt\event\KeyEvent::$VK_3:
                case \java\awt\event\KeyEvent::$VK_4:
                case \java\awt\event\KeyEvent::$VK_5:
                case \java\awt\event\KeyEvent::$VK_6:
                case \java\awt\event\KeyEvent::$VK_7:
                case \java\awt\event\KeyEvent::$VK_8:
                case \java\awt\event\KeyEvent::$VK_9:
                case \java\awt\event\KeyEvent::$VK_SEMICOLON:
                case \java\awt\event\KeyEvent::$VK_EQUALS:
                case \java\awt\event\KeyEvent::$VK_A:
                case \java\awt\event\KeyEvent::$VK_B:
                case \java\awt\event\KeyEvent::$VK_C:
                case \java\awt\event\KeyEvent::$VK_D:
                case \java\awt\event\KeyEvent::$VK_E:
                case \java\awt\event\KeyEvent::$VK_F:
                case \java\awt\event\KeyEvent::$VK_G:
                case \java\awt\event\KeyEvent::$VK_H:
                case \java\awt\event\KeyEvent::$VK_I:
                case \java\awt\event\KeyEvent::$VK_J:
                case \java\awt\event\KeyEvent::$VK_K:
                case \java\awt\event\KeyEvent::$VK_L:
                case \java\awt\event\KeyEvent::$VK_M:
                case \java\awt\event\KeyEvent::$VK_N:
                case \java\awt\event\KeyEvent::$VK_O:
                case \java\awt\event\KeyEvent::$VK_P:
                case \java\awt\event\KeyEvent::$VK_Q:
                case \java\awt\event\KeyEvent::$VK_R:
                case \java\awt\event\KeyEvent::$VK_S:
                case \java\awt\event\KeyEvent::$VK_T:
                case \java\awt\event\KeyEvent::$VK_U:
                case \java\awt\event\KeyEvent::$VK_V:
                case \java\awt\event\KeyEvent::$VK_W:
                case \java\awt\event\KeyEvent::$VK_X:
                case \java\awt\event\KeyEvent::$VK_Y:
                case \java\awt\event\KeyEvent::$VK_Z:
                case \java\awt\event\KeyEvent::$VK_OPEN_BRACKET:
                case \java\awt\event\KeyEvent::$VK_BACK_SLASH:
                case \java\awt\event\KeyEvent::$VK_CLOSE_BRACKET:
                case \java\awt\event\KeyEvent::$VK_NUMPAD0:
                case \java\awt\event\KeyEvent::$VK_NUMPAD1:
                case \java\awt\event\KeyEvent::$VK_NUMPAD2:
                case \java\awt\event\KeyEvent::$VK_NUMPAD3:
                case \java\awt\event\KeyEvent::$VK_NUMPAD4:
                case \java\awt\event\KeyEvent::$VK_NUMPAD5:
                case \java\awt\event\KeyEvent::$VK_NUMPAD6:
                case \java\awt\event\KeyEvent::$VK_NUMPAD7:
                case \java\awt\event\KeyEvent::$VK_NUMPAD8:
                case \java\awt\event\KeyEvent::$VK_NUMPAD9:
                case \java\awt\event\KeyEvent::$VK_MULTIPLY:
                case \java\awt\event\KeyEvent::$VK_ADD:
                case \java\awt\event\KeyEvent::$VK_SEPARATER:
                case \java\awt\event\KeyEvent::$VK_SUBTRACT:
                case \java\awt\event\KeyEvent::$VK_DECIMAL:
                case \java\awt\event\KeyEvent::$VK_DIVIDE:
                return true;
            default:
                return false;
        }
    }
}

\org\allbinary\input\KeyUtil::jclinit();

