<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScoresCanvasLevelChangeInputProcessor extends \org\allbinary\game\score\HighScoresCanvasInputProcessor implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $displayInfoSingleton = null;
    public $INSTRUCTIONS = null;
    public $myFontProcessor = null;
    public $anchor = 0;
    public $fontHeight = 0;
    public static $jci_HighScoresCanvasLevelChangeInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_HighScoresCanvasLevelChangeInputProcessor) {
            return;
        }
        self::$jci_HighScoresCanvasLevelChangeInputProcessor = true;
    }

    public function initFields_HighScoresCanvasLevelChangeInputProcessor() {
        $this->displayInfoSingleton = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->INSTRUCTIONS = '(Right = Next Track, Left = Previous Track)';
        $this->myFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        $this->fontHeight = 0;
        return $this;
    }
    public function jinit_HighScoresCanvasLevelChangeInputProcessor_1($highScoresCanvas) {
        $this->jinit_HighScoresCanvasInputProcessor_1($highScoresCanvas);
        $this->initFields_HighScoresCanvasLevelChangeInputProcessor();
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->fontHeight = $font->getHeight_0();
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function open_0() {
        \org\allbinary\game\input\event\GameKeyEventHandler::getInstance_0()->addListener_1($this);
    }
    public function close_0() {
        \org\allbinary\game\input\event\GameKeyEventHandler::getInstance_0()->removeListener_1($this);
    }
    public function update_0() {
        $list = $this->getGameKeyEventList_0();
        $size = $list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $anyType = $list->objectArray[$index];
            $key = \org\allbinary\game\input\event\GameKeyEventUtil::getKey_1($anyType);
            if (($key == \javax\microedition\lcdui\Canvas::$RIGHT)) {
                $this->getHighScoresCanvas_0()->getGameInfo_0()->nextGameLevel_0();
            } else if (($key == \javax\microedition\lcdui\Canvas::$LEFT)) {
                $this->getHighScoresCanvas_0()->getGameInfo_0()->previousGameLevel_0();
            }
            $this->getHighScoresCanvas_0()->executeUpdate_0();
        }
        $list->clear_0();
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $width = $this->displayInfoSingleton->getLastWidth_0();
        $topScoresWidth = (\JR::shr($graphics->getFont_0()->stringWidth_1($this->INSTRUCTIONS), 1));
        $graphics->drawString_4($this->INSTRUCTIONS, \JR::i32((\JR::shr($width, 1)) - $topScoresWidth), \JR::i32($this->fontHeight * 2), $this->anchor);
    }
}

\org\allbinary\game\score\HighScoresCanvasLevelChangeInputProcessor::jclinit();

