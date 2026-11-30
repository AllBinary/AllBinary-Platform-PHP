<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class AndroidNumberKeyToJ2MECanvasNumberKey extends \java\lang\Object_ {
    public static $jci_AndroidNumberKeyToJ2MECanvasNumberKey = false;
    public static $androidtoJavaMicroEditionKeyMap = null;

    public static function jclinit() {
        if (self::$jci_AndroidNumberKeyToJ2MECanvasNumberKey) {
            return;
        }
        self::$jci_AndroidNumberKeyToJ2MECanvasNumberKey = true;
        self::$androidtoJavaMicroEditionKeyMap = \JR::newArray(17, 0);
    }

    public function initFields_AndroidNumberKeyToJ2MECanvasNumberKey() {
        return $this;
    }
    public static function init_0() {
        self::$androidtoJavaMicroEditionKeyMap[\android\view\KeyEvent::$KEYCODE_0] = \javax\microedition\lcdui\Canvas::$KEY_NUM0;
        self::$androidtoJavaMicroEditionKeyMap[\android\view\KeyEvent::$KEYCODE_1] = \javax\microedition\lcdui\Canvas::$KEY_NUM1;
        self::$androidtoJavaMicroEditionKeyMap[\android\view\KeyEvent::$KEYCODE_2] = \javax\microedition\lcdui\Canvas::$KEY_NUM2;
        self::$androidtoJavaMicroEditionKeyMap[\android\view\KeyEvent::$KEYCODE_3] = \javax\microedition\lcdui\Canvas::$KEY_NUM3;
        self::$androidtoJavaMicroEditionKeyMap[\android\view\KeyEvent::$KEYCODE_4] = \javax\microedition\lcdui\Canvas::$KEY_NUM4;
        self::$androidtoJavaMicroEditionKeyMap[\android\view\KeyEvent::$KEYCODE_5] = \javax\microedition\lcdui\Canvas::$KEY_NUM5;
        self::$androidtoJavaMicroEditionKeyMap[\android\view\KeyEvent::$KEYCODE_6] = \javax\microedition\lcdui\Canvas::$KEY_NUM6;
        self::$androidtoJavaMicroEditionKeyMap[\android\view\KeyEvent::$KEYCODE_7] = \javax\microedition\lcdui\Canvas::$KEY_NUM7;
        self::$androidtoJavaMicroEditionKeyMap[\android\view\KeyEvent::$KEYCODE_8] = \javax\microedition\lcdui\Canvas::$KEY_NUM8;
        self::$androidtoJavaMicroEditionKeyMap[\android\view\KeyEvent::$KEYCODE_9] = \javax\microedition\lcdui\Canvas::$KEY_NUM9;
    }
    public function jinit_AndroidNumberKeyToJ2MECanvasNumberKey_0() {
        $this->jinit_Object_0();
        $this->initFields_AndroidNumberKeyToJ2MECanvasNumberKey();
        return $this;
    }
    public static function getKey_1($key) {
        if (($key < \count(self::$androidtoJavaMicroEditionKeyMap))) {
            $value = self::$androidtoJavaMicroEditionKeyMap[$key];
            if (($value != 0)) {
                return $value;
            }
        }
        return $key;
    }
}

\org\allbinary\game\input\AndroidNumberKeyToJ2MECanvasNumberKey::jclinit();

