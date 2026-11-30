<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\paint;

class AboutPaintable extends \org\allbinary\graphics\paint\Paintable implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $displayInfoSingleton = null;
    public $ABOUT = null;
    public $info = null;
    public $developers = null;
    public $paintableArray = null;
    public $myFontProcessor = null;
    public $charHeight = 0;
    public $aboutBeginWidth = 0;
    public $infoBeginWidth = null;
    public $developersBeginWidth = null;
    public $anchor = 0;
    public static $jci_AboutPaintable = false;

    public static function jclinit() {
        if (self::$jci_AboutPaintable) {
            return;
        }
        self::$jci_AboutPaintable = true;
    }

    public function initFields_AboutPaintable() {
        $this->displayInfoSingleton = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->ABOUT = \org\allbinary\graphics\displayable\CanvasStrings::getInstance_0()->ABOUT;
        $this->paintableArray = \JR::arr([$this]);
        $this->myFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public static function getInstance_2($info, $developers) {
        return (new \org\allbinary\game\paint\AboutPaintable())->jinit_AboutPaintable_2($info, $developers);
    }
    public function jinit_AboutPaintable_2($info, $developers) {
        $this->jinit_Paintable_0();
        $this->initFields_AboutPaintable();
        $this->info = $info;
        $this->infoBeginWidth = \JR::newArray(\count($this->info), 0);
        $this->developers = $developers;
        $this->developersBeginWidth = \JR::newArray(\count($this->developers), 0);
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->charHeight = $font->getHeight_0();
        $this->aboutBeginWidth = (\JR::shr($font->stringWidth_1($this->ABOUT), 1));
        $infoSize = \count($this->info);
        $index = 0;
        for (; ($index < $infoSize); $index = \JR::i32($index + 1)) {
            $this->infoBeginWidth[$index] = (\JR::shr($font->stringWidth_1($this->info[$index]), 1));
        }
        $size = \count($this->developers);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->developersBeginWidth[$index] = (\JR::shr($font->stringWidth_1($this->developers[$index]), 1));
        }
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function getPaintableArrayInstance_0() {
        return $this->paintableArray;
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $halfWidth = $this->displayInfoSingleton->getLastHalfWidth_0();
        $graphics->drawString_4($this->ABOUT, \JR::i32($halfWidth - $this->aboutBeginWidth), \JR::i32(2 * $this->charHeight), $this->anchor);
        $infoSize = \count($this->info);
        $index = 0;
        for (; ($index < $infoSize); $index = \JR::i32($index + 1)) {
            $graphics->drawString_4($this->info[$index], \JR::i32($halfWidth - $this->infoBeginWidth[$index]), \JR::i32((\JR::i32(4 + $index)) * $this->charHeight), $this->anchor);
        }
        $size = \count($this->developers);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $graphics->drawString_4($this->developers[$index], \JR::i32($halfWidth - $this->developersBeginWidth[$index]), \JR::i32((\JR::i32(\JR::i32(5 + $infoSize) + $index)) * $this->charHeight), $this->anchor);
        }
    }
}

\org\allbinary\game\paint\AboutPaintable::jclinit();

