<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class MultiSelectPaintable extends \org\allbinary\game\layer\SelectionHudPaintable {
    public $rootNameList = null;
    public $totalCharArray = null;
    public $rootNamesString = null;
    public $TOTAL = null;
    public $backgroundColor = 0;
    public $totalWidth = 0;
    public $textLine2Y = 0;
    public static $jci_MultiSelectPaintable = false;

    public static function jclinit() {
        if (self::$jci_MultiSelectPaintable) {
            return;
        }
        self::$jci_MultiSelectPaintable = true;
    }

    public function initFields_MultiSelectPaintable() {
        $this->rootNameList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->totalCharArray = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_CHAR_ARRAY;
        $this->rootNamesString = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->TOTAL = 'Total Selected: ';
        $this->backgroundColor = \JV::intValue_0(\org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->GREY);
        return $this;
    }
    public function jinit_MultiSelectPaintable_0() {
        $this->jinit_SelectionHudPaintable_0();
        $this->initFields_MultiSelectPaintable();
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        parent::updateMeasurement_1($graphics);
        $font = $graphics->getFont_0();
        $this->totalWidth = $font->stringWidth_1($this->TOTAL);
        $this->textLine2Y = (\JR::arith('PLUS', $this->y, $font->getHeight_0()));
    }
    public function update_1($list) {
        $this->clear_0();
        $size = $list->size_0();
        $this->totalCharArray = $this->getPrimitiveLongUtil_0()->getCharArray_1($size);
        $index = \JR::i32($list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $rtsLayer = $list->get_1($index);
            if ((!$this->rootNameList->contains_1($rtsLayer->getRootName_0()))) {
                $this->rootNameList->add_1($rtsLayer->getRootName_0());
            }
        }
        $COMMA_SEP = \org\allbinary\string\CommonSeps::getInstance_0()->COMMA_SEP;
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $index = \JR::i32($this->rootNameList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $rootName = $this->rootNameList->get_1($index);
            $stringBuffer->append_1($rootName);
            if (($index != 0)) {
                $stringBuffer->append_1($COMMA_SEP);
            }
        }
        $this->rootNamesString = $stringBuffer->toString_0();
    }
    public function clear_0() {
        $this->rootNameList->clear_0();
    }
    public function paint_1($graphics) {
        $graphics->setColor_1($this->backgroundColor);
        $graphics->drawRect_4($this->getX_0(), $this->y, $this->getWidth_0(), $this->getHeight_0());
        $graphics->setColor_1($this->getColor_0());
        $graphics->drawString_4($this->TOTAL, $this->textX, $this->y, 0);
        $graphics->drawChars_6($this->totalCharArray, 0, $this->getPrimitiveLongUtil_0()->getCurrentTotalDigits_0(), \JR::arith('PLUS', $this->textX, $this->totalWidth), $this->y, 0);
        $graphics->drawString_4($this->rootNamesString, $this->textX, $this->textLine2Y, 0);
    }
}

\org\allbinary\game\layer\MultiSelectPaintable::jclinit();

