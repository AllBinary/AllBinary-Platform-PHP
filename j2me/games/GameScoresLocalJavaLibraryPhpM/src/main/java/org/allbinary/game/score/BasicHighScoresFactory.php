<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class BasicHighScoresFactory extends \org\allbinary\game\score\HighScoresBase {
    public $logUtil = null;
    public $abeClientInformation = null;
    public $highScoresArray = null;
    public $TOP = null;
    public $SCORES = null;
    public $PERSONAL_HIGH_SCORES = null;
    public $FETCH = null;
    public static $jci_BasicHighScoresFactory = false;

    public static function jclinit() {
        if (self::$jci_BasicHighScoresFactory) {
            return;
        }
        self::$jci_BasicHighScoresFactory = true;
    }

    public function initFields_BasicHighScoresFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->highScoresArray = \JR::newArray(1, null);
        $this->TOP = 'Top';
        $this->SCORES = 'Scores';
        $this->PERSONAL_HIGH_SCORES = 'Personal Top Scores';
        $this->FETCH = 'fetchHighScores';
        return $this;
    }
    public function jinit_BasicHighScoresFactory_2($abeClientInformation, $softwareInformation) {
        $this->jinit_HighScoresBase_0();
        $this->initFields_BasicHighScoresFactory();
        $this->abeClientInformation = $abeClientInformation;
        return $this;
    }
    public function fetchHighScores_2($gameInfo, $highScoresResultsListener) {
        $this->logUtil->putF_3('Getting Local HighScores', $this, $this->FETCH);
        $this->fetchHighScoresPreload_3($gameInfo, $highScoresResultsListener, true);
    }
    public function fetchHighScoresPreload_3($gameInfo, $highScoresResultsListener, $preload) {
        try {
            $this->highScoresArray[0] = \org\allbinary\game\score\RecordStoreHighScores::getInstance_6($this->abeClientInformation, $gameInfo, $this->TOP, $this->PERSONAL_HIGH_SCORES, $this->SCORES, (new \org\allbinary\game\score\ScoreComparator())->jinit_ScoreComparator_1(true));
            $highScoresResultsListener->setHighScoresArray_1($this->highScoresArray);
        } catch (\Throwable $jxN69721) {
            $jcN69721 = \JR::caught($jxN69721);
            if (($jcN69721 instanceof \java\lang\Exception)) {
                $e = $jcN69721;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->FETCH, $e);
            } else {
                throw $jxN69721;
            }
        }
    }
    public function createHighScoresHelper_0() {
        return (new \org\allbinary\game\score\HighScoresHelper2())->jinit_HighScoresHelper2_0();
    }
    public static function loaded_1($index2) {
        if (($index2 >= 0)) {
            return true;
        }
        return false;
    }
}

\org\allbinary\game\score\BasicHighScoresFactory::jclinit();

