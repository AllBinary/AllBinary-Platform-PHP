<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\hud\basic\score;

class ScoreHudWidget extends \org\allbinary\game\ag\layer\hud\basic\NumberStringHud {
    public static $jci_ScoreHudWidget = false;

    public static function jclinit() {
        if (self::$jci_ScoreHudWidget) {
            return;
        }
        self::$jci_ScoreHudWidget = true;
    }

    public function initFields_ScoreHudWidget() {
        return $this;
    }
    public static function getInstance_3($maxscore, $location, $direction) {
        return (new \org\allbinary\game\ag\layer\hud\basic\score\ScoreHudWidget())->jinit_ScoreHudWidget_5($maxscore, $location, $direction, 2, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->GREY);
    }
    public function jinit_ScoreHudWidget_5($maxscore, $location, $direction, $bufferZone, $basicColor) {
        $this->jinit_NumberStringHud_6('Pts ', $maxscore, $location, $direction, $bufferZone, $basicColor);
        $this->initFields_ScoreHudWidget();
        $this->updateMaxHeight = 14;
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->updateMaxWidth = \JR::i32($font->getSize_0() * 5);
        parent::updateMeasurement_1($graphics);
    }
}

\org\allbinary\game\ag\layer\hud\basic\score\ScoreHudWidget::jclinit();

