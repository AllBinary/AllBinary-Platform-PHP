<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\paint;

class PressStartMenuPaintable extends \org\allbinary\graphics\paint\Paintable implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $displayInfo = null;
    public $PRESS_START = null;
    public $KEY_START = null;
    public $MENU_START = null;
    public $myFontProcessor = null;
    public $startString = null;
    public $timeDelayHelper = null;
    public $flash = false;
    public $anchor = 0;
    public $beginWidth = 0;
    public $line = 0;
    public static $jci_PressStartMenuPaintable = false;

    public static function jclinit() {
        if (self::$jci_PressStartMenuPaintable) {
            return;
        }
        self::$jci_PressStartMenuPaintable = true;
    }

    public function initFields_PressStartMenuPaintable() {
        $this->displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->PRESS_START = 'Press Screen To Start';
        $this->KEY_START = 'Press or Click F2 To Begin';
        $this->MENU_START = 'Press Start From The Menu To Begin';
        $this->myFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->startString = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->timeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(1100);
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public function jinit_PressStartMenuPaintable_0() {
        $this->jinit_Paintable_0();
        $this->initFields_PressStartMenuPaintable();
        if (\org\allbinary\input\motion\button\TouchScreenFactory::getInstance_0()->isTouch_0()) {
            $this->startString = $this->PRESS_START;
        } else if (\org\allbinary\AppletUtil::isAppletLoader_1($this)) {
            $this->startString = $this->KEY_START;
        } else {
            $this->startString = $this->MENU_START;
        }
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->beginWidth = (\JR::shr($graphics->getFont_0()->stringWidth_1($this->startString), 1));
        $this->line = \JR::i32((\JR::i32(4 * \org\allbinary\graphics\font\MyFontProcessor::defaultCharWidth_1($font))) + (\JR::shr($font->getHeight_0(), 1)));
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function paint_1($graphics) {
        if ($this->timeDelayHelper->isTimeTNT_0()) {
            if ($this->isFlash_0()) {
                $this->setFlash_1(false);
            } else {
                $this->setFlash_1(true);
            }
        }
        if ($this->isFlash_0()) {
            $this->myFontProcessor->process_1($graphics);
            $graphics->drawString_4($this->startString, \JR::i32($this->displayInfo->getLastHalfWidth_0() - $this->beginWidth), \JR::i32($this->displayInfo->getLastHeight_0() - $this->line), $this->anchor);
        }
    }
    public function setFlash_1($flash) {
        $this->flash = $flash;
    }
    public function isFlash_0() {
        return $this->flash;
    }
}

\org\allbinary\game\paint\PressStartMenuPaintable::jclinit();

