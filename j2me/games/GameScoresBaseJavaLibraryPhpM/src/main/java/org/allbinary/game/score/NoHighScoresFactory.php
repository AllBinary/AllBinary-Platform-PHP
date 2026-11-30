<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class NoHighScoresFactory extends \org\allbinary\game\score\HighScoresBase {
    public $logUtil = null;
    public $NO_HIGH_SCORES = null;
    public static $jci_NoHighScoresFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NoHighScoresFactory) {
            return;
        }
        self::$jci_NoHighScoresFactory = true;
        self::$instance = (new \org\allbinary\game\score\NoHighScoresFactory())->jinit_NoHighScoresFactory_0();
    }

    public function initFields_NoHighScoresFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->NO_HIGH_SCORES = \JR::newArray(0, null);
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_NoHighScoresFactory_0() {
        $this->jinit_HighScoresBase_0();
        $this->initFields_NoHighScoresFactory();
        return $this;
    }
    public function fetchHighScores_2($gameInfo, $highScoresResultsListener) {
        $this->logUtil->putF_3('Getting No HighScores', $this, 'fetchHighScores');
        $highScoresResultsListener->setHighScoresArray_1($this->NO_HIGH_SCORES);
    }
    public function createHighScoresHelper_0() {
        return (new \org\allbinary\game\score\HighScoresHelperBase())->jinit_HighScoresHelperBase_0();
    }
}

\org\allbinary\game\score\NoHighScoresFactory::jclinit();

