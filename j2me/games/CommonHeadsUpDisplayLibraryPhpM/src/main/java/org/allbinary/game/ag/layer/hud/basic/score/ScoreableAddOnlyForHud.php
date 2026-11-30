<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\hud\basic\score;

class ScoreableAddOnlyForHud extends \org\allbinary\game\score\Scoreable {
    public $scoreHudWidget = null;
    public static $jci_ScoreableAddOnlyForHud = false;

    public static function jclinit() {
        if (self::$jci_ScoreableAddOnlyForHud) {
            return;
        }
        self::$jci_ScoreableAddOnlyForHud = true;
    }

    public function initFields_ScoreableAddOnlyForHud() {
        return $this;
    }
    public function jinit_ScoreableAddOnlyForHud_1($scoreVectorGraphic) {
        $this->jinit_Scoreable_1(0);
        $this->initFields_ScoreableAddOnlyForHud();
        $this->scoreHudWidget = $scoreVectorGraphic;
        $this->getScoreHudWidget_0()->set_1(0);
        return $this;
    }
    public function removePoints_1($points) {
    }
    public function addPoints_1($points) {
        parent::addPoints_1($points);
        $this->getScoreHudWidget_0()->add_1($points);
    }
    public function getScoreHudWidget_0() {
        return $this->scoreHudWidget;
    }
}

\org\allbinary\game\ag\layer\hud\basic\score\ScoreableAddOnlyForHud::jclinit();

