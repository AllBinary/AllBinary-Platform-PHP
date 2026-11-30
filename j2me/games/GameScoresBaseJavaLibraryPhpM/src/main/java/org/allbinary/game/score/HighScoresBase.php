<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScoresBase extends \java\lang\Object_ implements \org\allbinary\game\score\HighScoresFactoryInterface {
    public $commonStrings = null;
    public static $jci_HighScoresBase = false;

    public static function jclinit() {
        if (self::$jci_HighScoresBase) {
            return;
        }
        self::$jci_HighScoresBase = true;
    }

    public function initFields_HighScoresBase() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_HighScoresBase_0() {
        $this->jinit_Object_0();
        $this->initFields_HighScoresBase();
        return $this;
    }
    public function fetchHighScores_2($gameInfo, $highScoresResultsListener) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function fetchHighScoresPreload_3($gameInfo, $highScoresResultsListener, $preload) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function createHighScoresHelper_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\game\score\HighScoresBase::jclinit();

