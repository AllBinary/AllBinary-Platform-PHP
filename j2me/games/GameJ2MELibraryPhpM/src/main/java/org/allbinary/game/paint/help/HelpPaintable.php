<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\paint\help;

class HelpPaintable extends \org\allbinary\graphics\paint\Paintable implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $displayInfo = null;
    public $updateMyFontProcessor = null;
    public $myFontProcessor = null;
    public $anchor = 0;
    public $title = null;
    public $inputInfo = null;
    public $basicColor = null;
    public $titleBeginWidth = 0;
    public $beginWidthArray = null;
    public $charHeight = 0;
    public static $jci_HelpPaintable = false;

    public static function jclinit() {
        if (self::$jci_HelpPaintable) {
            return;
        }
        self::$jci_HelpPaintable = true;
    }

    public function initFields_HelpPaintable() {
        $this->displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->updateMyFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->myFontProcessor = $this->updateMyFontProcessor;
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        $this->inputInfo = \org\allbinary\logic\string\StringUtil::getInstance_0()->getArrayInstance_0();
        $this->beginWidthArray = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY;
        return $this;
    }
    public function jinit_HelpPaintable_3($title, $backgroundBasicColor, $basicColor) {
        $this->jinit_Paintable_0();
        $this->initFields_HelpPaintable();
        $this->title = $title;
        $this->basicColor = $basicColor;
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->titleBeginWidth = (\JR::shr($font->stringWidth_1($this->title), 1));
        $this->charHeight = $font->getHeight_0();
        $size = \count($this->inputInfo);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->beginWidthArray[$index] = (\JR::shr($font->stringWidth_1($this->inputInfo[$index]), 1));
        }
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function setInputInfoP_1($inputInfo) {
        $this->inputInfo = $inputInfo;
        $this->beginWidthArray = \JR::newArray(\count($this->inputInfo), 0);
        $this->myFontProcessor = $this->updateMyFontProcessor;
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $halfWidth = $this->displayInfo->getLastHalfWidth_0();
        $graphics->setColor_1($this->basicColor->intValue_0());
        $graphics->drawString_4($this->title, \JR::i32($halfWidth - $this->titleBeginWidth), $this->charHeight, $this->anchor);
        $size = \count($this->inputInfo);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $graphics->drawString_4($this->inputInfo[$index], \JR::i32($halfWidth - $this->beginWidthArray[$index]), \JR::i32((\JR::i32($index + 3)) * $this->charHeight), $this->anchor);
        }
    }
}

\org\allbinary\game\paint\help\HelpPaintable::jclinit();

