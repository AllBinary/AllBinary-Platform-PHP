<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScoresHelperBase extends \java\lang\Object_ implements \org\allbinary\game\score\HighScoresHelperBaseInterface {
    public $logUtil = null;
    public $highScoresArrayP = null;
    public static $jci_HighScoresHelperBase = false;

    public static function jclinit() {
        if (self::$jci_HighScoresHelperBase) {
            return;
        }
        self::$jci_HighScoresHelperBase = true;
    }

    public function initFields_HighScoresHelperBase() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->highScoresArrayP = \org\allbinary\game\score\LastFetchHighScoresFactory::getInstance_0()->highScoresArray;
        return $this;
    }

    public function jinit_HighScoresHelperBase_0() {
        $this->jinit_Object_0();
        $this->initFields_HighScoresHelperBase();
        return $this;
    }
    public function setHighScoresArray_1($highScoresArrayP) {
        if (($highScoresArrayP !== null)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($commonStrings->START)->appendint_1(\count($highScoresArrayP))->toString_0(), $this, 'setHighScoresArray');
        } else {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->START, $this, 'setHighScoresArray');
        }
        $this->highScoresArrayP = $highScoresArrayP;
    }
    public function getNextHighScores_0() {
        return \org\allbinary\game\score\NullHighScoresSingletonFactory::getInstance_0();
    }
    public function isAnyHighScores_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setSelectedHighScores_1($selectedHighScores) {
    }
    public function getSelectedHighScores_0() {
        return \org\allbinary\game\score\NullHighScoresSingletonFactory::getInstance_0();
    }
    public function getHighScoresArray_0() {
        return $this->highScoresArrayP;
    }
    public function selectHighScores_0() {
    }
}

\org\allbinary\game\score\HighScoresHelperBase::jclinit();

