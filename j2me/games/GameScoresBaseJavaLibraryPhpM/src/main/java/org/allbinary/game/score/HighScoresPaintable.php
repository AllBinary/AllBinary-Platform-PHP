<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScoresPaintable extends \org\allbinary\graphics\paint\Paintable implements \org\allbinary\graphics\color\ColorChangeListener, \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $displayInfoSingleton = null;
    public $myFontProcessor = null;
    public $basicColor = null;
    public $highScores = null;
    public $anchor = 0;
    public $charHeight = 0;
    public static $jci_HighScoresPaintable = false;

    public static function jclinit() {
        if (self::$jci_HighScoresPaintable) {
            return;
        }
        self::$jci_HighScoresPaintable = true;
    }

    public function initFields_HighScoresPaintable() {
        $this->displayInfoSingleton = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->myFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->basicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE;
        $this->highScores = \org\allbinary\game\score\NullHighScoresSingletonFactory::getInstance_0();
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public function jinit_HighScoresPaintable_0() {
        $this->jinit_Paintable_0();
        $this->initFields_HighScoresPaintable();
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->charHeight = $font->getHeight_0();
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function onEvent_1($eventObject) {
        $colorChangeEvent = $eventObject;
        $this->basicColor = $colorChangeEvent->getBasicColorP_0();
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $width = $this->displayInfoSingleton->getLastWidth_0();
        $height = $this->displayInfoSingleton->getLastHeight_0();
        $graphics->setColor_1($this->getBasicColorP_0()->intValue_0());
        $heading = $this->highScores->getHeading_0();
        $topScoresWidth = (\JR::shr($graphics->getFont_0()->stringWidth_1($heading), 1));
        $charHeight = $this->charHeight;
        $graphics->drawString_4($heading, \JR::i32((\JR::shr($width, 1)) - $topScoresWidth), $charHeight, $this->anchor);
        $graphics->drawString_4($this->highScores->getColumnOneHeading_0(), 10, \JR::i32($charHeight * 3), $this->anchor);
        $columnTwoHeading = $this->highScores->getColumnTwoHeading_0();
        $columnTwoHeadingWidth = $graphics->getFont_0()->stringWidth_1($columnTwoHeading);
        $graphics->drawString_4($columnTwoHeading, \JR::i32(\JR::i32($width - 10) - $columnTwoHeadingWidth), \JR::i32($charHeight * 3), $this->anchor);
        $index = 4;
        $largestSecondColumnWidth = $columnTwoHeadingWidth;
        $list = $this->highScores->getList_0();
        $size = $list->size_0();
        $vectorIndex = 0;
        $highScore = null;
        while ((($vectorIndex < $size) && (\JR::i32($charHeight * $index) < \JR::i32($height - (\JR::i32($charHeight * 2)))))) {
            $highScore = $list->objectArray[$vectorIndex];
            $nextScoreWidth = $graphics->getFont_0()->stringWidth_1($highScore->getScoreString_0());
            if (($nextScoreWidth > $largestSecondColumnWidth)) {
                $largestSecondColumnWidth = $nextScoreWidth;
            }
            $vectorIndex = \JR::i32($vectorIndex + 1);
        }
        $vectorIndex = 0;
        while ((($vectorIndex < $size) && (\JR::i32($charHeight * $index) < \JR::i32($height - (\JR::i32($charHeight * 2)))))) {
            $highScore = $list->objectArray[$vectorIndex];
            $graphics->drawString_4($highScore->getName_0(), 10, \JR::i32($charHeight * $index), $this->anchor);
            $graphics->drawString_4($highScore->getScoreString_0(), \JR::i32(\JR::i32($width - 10) - $largestSecondColumnWidth), \JR::i32($charHeight * $index), $this->anchor);
            $index = \JR::i32($index + 1);
            $vectorIndex = \JR::i32($vectorIndex + 1);
        }
    }
    public function setBasicColorP_1($basicColor) {
        $this->basicColor = $basicColor;
    }
    public function getBasicColorP_0() {
        return $this->basicColor;
    }
    public function setHighScores_1($highScores) {
        $this->highScores = $highScores;
    }
}

\org\allbinary\game\score\HighScoresPaintable::jclinit();

