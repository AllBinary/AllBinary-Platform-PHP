<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class SmallBasicColorCacheFactory extends \java\lang\Object_ {
    public $SIZE = 0;
    public $INDEX_TO_COLOR = null;
    public $BASIC_COLOR_ARRAY = null;
    public $colorIndex = 0;
    public static $jci_SmallBasicColorCacheFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SmallBasicColorCacheFactory) {
            return;
        }
        self::$jci_SmallBasicColorCacheFactory = true;
        self::$instance = (new \org\allbinary\graphics\color\SmallBasicColorCacheFactory())->jinit_SmallBasicColorCacheFactory_0();
    }

    public function initFields_SmallBasicColorCacheFactory() {
        $this->SIZE = 255;
        $this->INDEX_TO_COLOR = \JR::newArray($this->SIZE, 0);
        $this->BASIC_COLOR_ARRAY = \JR::newArray($this->SIZE, null);
        $this->colorIndex = 0;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_SmallBasicColorCacheFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SmallBasicColorCacheFactory();
        return $this;
    }
    public function add_1($basicDefaultColor) {
        $this->BASIC_COLOR_ARRAY[$this->colorIndex] = $basicDefaultColor;
        $this->INDEX_TO_COLOR[$this->colorIndex] = $basicDefaultColor->intValue_0();
        $this->colorIndex = \JR::i32($this->colorIndex + 1);
    }
    public function getAndOrCreate_1($colorAsInt) {
        $basicColor = null;
        $index = 0;
        for (; ($index < $this->SIZE); $index = \JR::i32($index + 1)) {
            if (($this->INDEX_TO_COLOR[$index] == $colorAsInt)) {
                return $this->BASIC_COLOR_ARRAY[$index];
            }
        }
        $ALPHA_MASK = \JR::i32(0xFF000000);
        $basicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->createInstanceAN_3(($colorAsInt & $ALPHA_MASK), ($colorAsInt & 0x00FFFFFF), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->add_1($basicColor);
        return $basicColor;
    }
}

\org\allbinary\graphics\color\SmallBasicColorCacheFactory::jclinit();

