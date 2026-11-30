<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class BasicHighScoresFactory extends \org\allbinary\game\score\HighScoresBase {
    public $logUtil = null;
    public $abeClientInformation = null;
    public $softwareInformation = null;
    public $highScoresArray = null;
    public $TOP = null;
    public $SCORES = null;
    public $PERSONAL_HIGH_SCORES = null;
    public $WORLD_TOP_SCORES = null;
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
        $this->highScoresArray = \JR::newArray(2, null);
        $this->TOP = 'Top';
        $this->SCORES = 'Scores';
        $this->PERSONAL_HIGH_SCORES = 'Personal Top Scores';
        $this->WORLD_TOP_SCORES = 'World Top Scores';
        $this->FETCH = 'fetchHighScores';
        return $this;
    }
    public function jinit_BasicHighScoresFactory_2($abeClientInformation, $softwareInformation) {
        $this->jinit_HighScoresBase_0();
        $this->initFields_BasicHighScoresFactory();
        $this->abeClientInformation = $abeClientInformation;
        $this->softwareInformation = $softwareInformation;
        return $this;
    }
    public function fetchHighScores_2($gameInfo, $highScoresResultsListener) {
        $this->logUtil->putF_3('Getting Remote/Local HighScores', $this, $this->FETCH);
        $this->fetchHighScoresPreload_3($gameInfo, $highScoresResultsListener, true);
    }
    public function fetchHighScoresPreload_3($gameInfo, $highScoresResultsListener, $preload) {
        \org\allbinary\thread\SecondaryThreadPool::getInstance_0()->runTask_1((new \org\allbinary\game\score\BasicHighScoresFactory_BasicHighScoresFactory_Anon_fetchHighScoresPreload_1())->jinit_BasicHighScoresFactory_BasicHighScoresFactory_Anon_fetchHighScoresPreload_1_4($gameInfo, $preload, $highScoresResultsListener, $this));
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

class BasicHighScoresFactory_BasicHighScoresFactory_Anon_fetchHighScoresPreload_1 extends \org\allbinary\thread\ARunnable {
    public $gameInfo = null;
    public $preload = false;
    public $highScoresResultsListener = null;
    public $jouter = null;
    public static $jci_BasicHighScoresFactory_BasicHighScoresFactory_Anon_fetchHighScoresPreload_1 = false;

    public static function jclinit() {
        if (self::$jci_BasicHighScoresFactory_BasicHighScoresFactory_Anon_fetchHighScoresPreload_1) {
            return;
        }
        self::$jci_BasicHighScoresFactory_BasicHighScoresFactory_Anon_fetchHighScoresPreload_1 = true;
    }

    public function initFields_BasicHighScoresFactory_BasicHighScoresFactory_Anon_fetchHighScoresPreload_1() {
        return $this;
    }
        public function jinit_BasicHighScoresFactory_BasicHighScoresFactory_Anon_fetchHighScoresPreload_1_4($gameInfo, $preload, $highScoresResultsListener, $jouter) {
            $this->jinit_ARunnable_0();
            $this->initFields_BasicHighScoresFactory_BasicHighScoresFactory_Anon_fetchHighScoresPreload_1();
            $this->gameInfo = $gameInfo;
            $this->preload = $preload;
            $this->highScoresResultsListener = $highScoresResultsListener;
            $this->jouter = $jouter;
            return $this;
        }
        public function run_0() {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            try {
                $logUtil->putF_3($this->jouter->commonStrings->START, $this, $this->jouter->FETCH);
                $this->jouter->highScoresArray[0] = \org\allbinary\game\score\RecordStoreHighScores::getInstance_6($this->jouter->abeClientInformation, $this->gameInfo, $this->jouter->TOP, $this->jouter->PERSONAL_HIGH_SCORES, $this->jouter->SCORES, (new \org\allbinary\game\score\ScoreComparator())->jinit_ScoreComparator_1(true));
                $gameType = $this->gameInfo->getGameType_0();
                $gameTypeFactory = \org\allbinary\game\GameTypeFactory::getInstance_0();
                $gameInfo2 = $this->gameInfo;
                if (((\JR::same($gameType, $gameTypeFactory->SINGLE_PLAYER)) || (\JR::same($gameType, $gameTypeFactory->BOT)))) {
                    $gameInfo2 = \org\allbinary\game\BasicHighScoresGameInfoFactory::getInstance_0()->SINGLE_PLAYER_SERVER;
                } else if ((\JR::same($gameType, $gameTypeFactory->MULTI_PLAYER))) {
                    $gameInfo2 = \org\allbinary\game\BasicHighScoresGameInfoFactory::getInstance_0()->MULTI_PLAYER_SERVER;
                }
                $this->jouter->highScoresArray[1] = \org\allbinary\game\score\remote\RemoteHighScores::getInstancePreload_7($this->jouter->abeClientInformation, $this->jouter->softwareInformation, $gameInfo2, $this->jouter->WORLD_TOP_SCORES, $this->jouter->SCORES, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE, $this->preload);
                $logUtil->putF_3($this->jouter->commonStrings->END, $this, $this->jouter->FETCH);
                \org\allbinary\game\score\LastFetchHighScoresFactory::getInstance_0()->highScoresArray = $this->jouter->highScoresArray;
                $this->highScoresResultsListener->setHighScoresArray_1($this->jouter->highScoresArray);
            } catch (\Throwable $jxN71417) {
                $jcN71417 = \JR::caught($jxN71417);
                if (($jcN71417 instanceof \java\lang\Exception)) {
                    $e = $jcN71417;
                $logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->jouter->FETCH, $e);
                } else {
                    throw $jxN71417;
                }
            }
        }
}

\org\allbinary\game\score\BasicHighScoresFactory::jclinit();
\org\allbinary\game\score\BasicHighScoresFactory_BasicHighScoresFactory_Anon_fetchHighScoresPreload_1::jclinit();

