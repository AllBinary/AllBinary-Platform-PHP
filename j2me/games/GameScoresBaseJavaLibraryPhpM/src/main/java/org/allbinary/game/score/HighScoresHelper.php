<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScoresHelper extends \org\allbinary\game\score\HighScoresHelperBase {
    public $circularIndexUtil = null;
    public $lastIndex = 0;
    public static $jci_HighScoresHelper = false;

    public static function jclinit() {
        if (self::$jci_HighScoresHelper) {
            return;
        }
        self::$jci_HighScoresHelper = true;
    }

    public function initFields_HighScoresHelper() {
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstanceAt_2(0, 0);
        $this->lastIndex = -1;
        return $this;
    }

    public function jinit_HighScoresHelper_0() {
        $this->jinit_HighScoresHelperBase_0();
        $this->initFields_HighScoresHelper();
        return $this;
    }
    public function setHighScoresArray_1($highScoresArrayP) {
        parent::setHighScoresArray_1($highScoresArrayP);
        $this->circularIndexUtil->setSize_1(\count($this->highScoresArrayP));
    }
    public function getNextHighScores_0() {
        $highScores = $this->highScoresArrayP[$this->circularIndexUtil->getIndex_0()];
        $index = 0;
        while ((((($highScores->getTotal_0() < 1) || ($this->lastIndex == $this->circularIndexUtil->getIndex_0()))) && ($index < \count($this->highScoresArrayP)))) {
            $this->circularIndexUtil->next_0();
            $highScores = $this->highScoresArrayP[$this->circularIndexUtil->getIndex_0()];
            $index = \JR::i32($index + 1);
        }
        $this->lastIndex = $this->circularIndexUtil->getIndex_0();
        return $highScores;
    }
    public function isAnyHighScores_0() {
        if ((\count($this->highScoresArrayP) < 1)) {
            return false;
        }
        $anyScores = false;
        $highScores = null;
        $index = \JR::i32(\count($this->highScoresArrayP) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $highScores = $this->highScoresArrayP[$index];
            if (($highScores->getTotal_0() > 0)) {
                $anyScores = true;
            }
        }
        return $anyScores;
    }
}

\org\allbinary\game\score\HighScoresHelper::jclinit();

