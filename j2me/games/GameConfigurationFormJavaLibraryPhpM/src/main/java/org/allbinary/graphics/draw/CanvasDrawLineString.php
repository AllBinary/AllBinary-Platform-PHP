<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\draw;

class CanvasDrawLineString extends \java\lang\Object_ implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $drawStringUtil = null;
    public $myFontProcessor = null;
    public $x = 0;
    public $y = 0;
    public $fontHeight = 0;
    public static $jci_CanvasDrawLineString = false;
    public static $NULL_CANVAS_DRAW_LINE_STRING = null;

    public static function jclinit() {
        if (self::$jci_CanvasDrawLineString) {
            return;
        }
        self::$jci_CanvasDrawLineString = true;
        self::$NULL_CANVAS_DRAW_LINE_STRING = (new \org\allbinary\graphics\draw\CanvasDrawLineString())->jinit_CanvasDrawLineString_2(0, 0);
    }

    public function initFields_CanvasDrawLineString() {
        $this->drawStringUtil = \org\allbinary\graphics\draw\DrawStringUtil::getInstance_0();
        $this->myFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->fontHeight = 0;
        return $this;
    }
    public function jinit_CanvasDrawLineString_2($x, $y) {
        $this->jinit_Object_0();
        $this->initFields_CanvasDrawLineString();
        $this->x = $x;
        $this->y = $y;
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->fontHeight = $font->getHeight_0();
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function paint_3($graphics, $string, $line) {
        $this->myFontProcessor->process_1($graphics);
        $this->drawStringUtil->drawCenterString_6($graphics, $string, 0, \JS::length_0($string), $this->x, \JR::i32($this->y + (\JR::i32($line * $this->fontHeight))));
    }
}

\org\allbinary\graphics\draw\CanvasDrawLineString::jclinit();

