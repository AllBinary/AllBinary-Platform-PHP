<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScoresHelper2 extends \org\allbinary\game\score\HighScoresHelperBase {
    public $circularIndexUtil = null;
    public $selectedHighScores = null;
    public static $jci_HighScoresHelper2 = false;

    public static function jclinit() {
        if (self::$jci_HighScoresHelper2) {
            return;
        }
        self::$jci_HighScoresHelper2 = true;
    }

    public function initFields_HighScoresHelper2() {
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstanceAt_2(0, 0);
        $this->selectedHighScores = \org\allbinary\game\score\NullHighScoresSingletonFactory::getInstance_0();
        return $this;
    }

    public function jinit_HighScoresHelper2_0() {
        $this->jinit_HighScoresHelperBase_0();
        $this->initFields_HighScoresHelper2();
        return $this;
    }
    public function setSelectedHighScores_1($selectedHighScores) {
        $this->selectedHighScores = $selectedHighScores;
    }
    public function getSelectedHighScores_0() {
        return $this->selectedHighScores;
    }
    public function setHighScoresArray_1($highScoresArrayP) {
        parent::setHighScoresArray_1($highScoresArrayP);
        $this->circularIndexUtil->setSize_1(\count($this->highScoresArrayP));
        $this->selectHighScores_0();
    }
    public function selectHighScores_0() {
        if ((\count($this->highScoresArrayP) == 0)) {
            $this->setSelectedHighScores_1(\org\allbinary\game\score\NullHighScoresSingletonFactory::getInstance_0());
            return;
        }
        $this->circularIndexUtil->next_0();
        $highScores = $this->highScoresArrayP[$this->circularIndexUtil->getIndex_0()];
        $index = 0;
        while ((($highScores->getTotal_0() < 1) && ($index < \count($this->highScoresArrayP)))) {
            $highScores = $this->highScoresArrayP[$this->circularIndexUtil->next_0()];
            $index = \JR::i32($index + 1);
        }
        $this->setSelectedHighScores_1($highScores);
    }
}

\org\allbinary\game\score\HighScoresHelper2::jclinit();

