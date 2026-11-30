<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class BasicColorFactory extends \java\lang\Object_ {
    public $NULL_COLOR = null;
    public $TAN = null;
    public $SKIN_PINK = null;
    public $RED = null;
    public $LIGHT_RED = null;
    public $DARK_GREEN = null;
    public $GREEN = null;
    public $LIGHT_GREEN = null;
    public $PURPLE = null;
    public $BLUE = null;
    public $LIGHT_BLUE = null;
    public $VERY_LIGHT_BLUE = null;
    public $PUCE = null;
    public $AQUA = null;
    public $YELLOW = null;
    public $PINK = null;
    public $BLACK = null;
    public $GREY = null;
    public $LIGHT_GREY = null;
    public $DARK_GREY = null;
    public $ORANGE = null;
    public $BROWN = null;
    public $WHITE = null;
    public $TRANSPARENT_COLOR = null;
    public $TRANSPARENT_GREY = null;
    public $TRANSPARENT_BLACK = null;
    public $TRANSPARENT_RED = null;
    public $CLEAR_COLOR = null;
    public $BORDER_COLOR = null;
    public static $jci_BasicColorFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicColorFactory) {
            return;
        }
        self::$jci_BasicColorFactory = true;
        self::$instance = (new \org\allbinary\graphics\color\BasicColorFactory())->jinit_BasicColorFactory_0();
    }

    public function initFields_BasicColorFactory() {
        $this->NULL_COLOR = $this->createInstanceARGB_5(255, 255, 255, 255, 'null color');
        $this->TAN = $this->createInstance_1(0xE9D8B5);
        $this->SKIN_PINK = $this->createInstance_1(0xFDCECE);
        $this->RED = $this->createInstanceAN_3(\org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ALPHA, 0xFF0000, 'red');
        $this->LIGHT_RED = $this->createInstanceAN_3(\org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ALPHA, 0xFFA0A0, 'light red');
        $this->DARK_GREEN = $this->createInstance_1(0x00FF00);
        $this->GREEN = $this->createInstanceAN_3(\org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ALPHA, 0x00DD00, 'green');
        $this->LIGHT_GREEN = $this->createInstance_1(0x007700);
        $this->PURPLE = $this->createInstanceAN_3(\org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ALPHA, 0x400040, 'purple');
        $this->BLUE = $this->createInstanceAN_3(\org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ALPHA, 0x0000FF, 'blue');
        $this->LIGHT_BLUE = $this->createInstance_1(0x00aaff);
        $this->VERY_LIGHT_BLUE = $this->createInstance_1(0x000033);
        $this->PUCE = $this->createInstance_1(0xFF00AA);
        $this->AQUA = $this->createInstance_1(0x00FFFF);
        $this->YELLOW = $this->createInstanceAN_3(\org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ALPHA, 0xFFFF00, 'yellow');
        $this->PINK = $this->createInstance_1(0xFF00FF);
        $this->BLACK = $this->createInstanceAN_3(\org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ALPHA, 0x000000, 'black');
        $this->GREY = $this->createInstanceAN_3(\org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ALPHA, 0xAAAAAA, 'grey');
        $this->LIGHT_GREY = $this->createInstance_1(0xC0C0C0);
        $this->DARK_GREY = $this->createInstance_1(0x404040);
        $this->ORANGE = $this->createInstance_1(0xe07718);
        $this->BROWN = $this->createInstance_1(0x956B00);
        $this->WHITE = $this->createInstance_1(0xFFFFFF);
        $this->TRANSPARENT_COLOR = $this->createInstanceAN_3(0x00000000, 0x000000, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->TRANSPARENT_GREY = $this->createInstanceAN_3(0x52000000, 0xECECEC, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->TRANSPARENT_BLACK = $this->createInstanceAN_3(0x52000000, 0x000000, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->TRANSPARENT_RED = $this->createInstanceAN_3(0x52000000, 0xFF0000, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->CLEAR_COLOR = $this->BLACK;
        $this->BORDER_COLOR = $this->WHITE;
        return $this;
    }

    public function jinit_BasicColorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicColorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function createInstance_1($value) {
        return (new \org\allbinary\graphics\color\BasicColor())->jinit_BasicColor_3(\org\allbinary\graphics\color\BasicColorUtil::getInstance_0()->ALPHA, $value, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function createInstanceA_2($alphaValue, $value) {
        return (new \org\allbinary\graphics\color\BasicColor())->jinit_BasicColor_3($alphaValue, $value, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function createInstanceAN_3($alphaValue, $value, $name) {
        return (new \org\allbinary\graphics\color\BasicColor())->jinit_BasicColor_3($alphaValue, $value, $name);
    }
    public function createInstanceARGB_5($alphaValue, $r, $g, $b, $name) {
        $ALPHA_MASK = \JR::i32(0xFF000000);
        return (new \org\allbinary\graphics\color\BasicColor())->jinit_BasicColor_3($alphaValue, \JR::i32(\JR::i32(\JR::i32((((\JR::shl($alphaValue, 24)) & $ALPHA_MASK)) + (((\JR::shl($r, 16)) & 0x00FF0000))) + (((\JR::shl($g, 8)) & 0x0000FF00))) + (($b & 0x000000FF))), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
}

\org\allbinary\graphics\color\BasicColorFactory::jclinit();

