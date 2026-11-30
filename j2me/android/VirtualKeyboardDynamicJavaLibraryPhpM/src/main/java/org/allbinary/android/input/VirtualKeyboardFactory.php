<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input;

class VirtualKeyboardFactory extends \java\lang\Object_ {
    public static $jci_VirtualKeyboardFactory = false;
    public static $virtualKeyboard = null;

    public static function jclinit() {
        if (self::$jci_VirtualKeyboardFactory) {
            return;
        }
        self::$jci_VirtualKeyboardFactory = true;
        self::$virtualKeyboard = \org\allbinary\android\input\VirtualKeyboard::$NULL_VIRTUAL_KEYBOARD;
    }

    public function initFields_VirtualKeyboardFactory() {
        return $this;
    }

    public function jinit_VirtualKeyboardFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_VirtualKeyboardFactory();
        return $this;
    }
    public static function init_1($activity) {
        $SDK_VERSION = \org\allbinary\android\AndroidInfoFactory::getInstance_0()->getVersion_0();
        if (($SDK_VERSION <= 2)) {
            self::$virtualKeyboard = (new \org\allbinary\android\input\api1\VirtualKeyboardAPI1())->jinit_VirtualKeyboardAPI1_1($activity);
        } else {
            self::$virtualKeyboard = (new \org\allbinary\android\input\api3\VirtualKeyboardAPI3())->jinit_VirtualKeyboardAPI3_1($activity);
        }
    }
    public static function getInstance_0() {
        return self::$virtualKeyboard;
    }
}

\org\allbinary\android\input\VirtualKeyboardFactory::jclinit();

