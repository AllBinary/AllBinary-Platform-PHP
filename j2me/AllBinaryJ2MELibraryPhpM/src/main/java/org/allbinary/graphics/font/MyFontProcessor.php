<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\font;

class MyFontProcessor extends \java\lang\Object_ {
    public static $jci_MyFontProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MyFontProcessor) {
            return;
        }
        self::$jci_MyFontProcessor = true;
        self::$instance = (new \org\allbinary\graphics\font\MyFontProcessor())->jinit_MyFontProcessor_0();
    }

    public function initFields_MyFontProcessor() {
        return $this;
    }

    public function jinit_MyFontProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_MyFontProcessor();
        return $this;
    }
    public static function defaultCharWidth_1($font) {
        return $font->charWidth_1(67);
    }
    public static function defaultStringWidth_2($font, $size) {
        return \JR::arith('MULTIPLY', \org\allbinary\graphics\font\MyFontProcessor::defaultCharWidth_1($font), $size);
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function process_1($graphics) {
    }
}

\org\allbinary\graphics\font\MyFontProcessor::jclinit();

