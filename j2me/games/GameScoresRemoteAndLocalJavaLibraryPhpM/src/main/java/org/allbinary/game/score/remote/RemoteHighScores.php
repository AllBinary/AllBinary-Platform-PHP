<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score\remote;

class RemoteHighScores extends \org\allbinary\game\score\HighScores {
    public $logUtil = null;
    public $enumerationUtil = null;
    public $abeClientInformation = null;
    public $softwareInformation = null;
    public $ascending = null;
    public $ASCENDING = null;
    public static $jci_RemoteHighScores = false;
    public static $hashTable = null;

    public static function jclinit() {
        if (self::$jci_RemoteHighScores) {
            return;
        }
        self::$jci_RemoteHighScores = true;
        self::$hashTable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
    }

    public function initFields_RemoteHighScores() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->enumerationUtil = \org\allbinary\util\EnumerationUtil::getInstance_0();
        $this->ASCENDING = 'ASCENDING';
        return $this;
    }
    public function jinit_RemoteHighScores_7($abeClientInformation, $softwareInformation, $gameInfo, $heading, $columnTwoHeading, $ascending, $preload) {
        $this->jinit_HighScores_3($gameInfo->toString_0(), $heading, $columnTwoHeading);
        $this->initFields_RemoteHighScores();
        $this->abeClientInformation = $abeClientInformation;
        $this->softwareInformation = $softwareInformation;
        $this->setAscending_1($ascending);
        if ($preload) {
            \org\allbinary\game\score\remote\RemoteHighScoresProcessorFactory::getInstance_0()->process_3($this, $this->abeClientInformation, $gameInfo);
        }
        return $this;
    }
    public static function getInstance_6($abeClientInformation, $softwareInformation, $gameInfo, $heading, $columnTwoHeading, $isAscending) {
        return \org\allbinary\game\score\remote\RemoteHighScores::getInstancePreload_7($abeClientInformation, $softwareInformation, $gameInfo, $heading, $columnTwoHeading, $isAscending, true);
    }
    public static function getInstancePreload_7($abeClientInformation, $softwareInformation, $gameInfo, $heading, $columnTwoHeading, $isAscending, $preload) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            $highScores = self::$hashTable->get_1($gameInfo);
            if (($highScores === null)) {
                $highScores = (new \org\allbinary\game\score\remote\RemoteHighScores())->jinit_RemoteHighScores_7($abeClientInformation, $softwareInformation, $gameInfo, $heading, $columnTwoHeading, $isAscending, $preload);
                self::$hashTable->put_2($gameInfo, $highScores);
            }
            return $highScores;
        } catch (\Throwable $jxN71481) {
            $jcN71481 = \JR::caught($jxN71481);
            if (($jcN71481 instanceof \java\lang\Exception)) {
                $e = $jcN71481;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $logUtil->put_4($commonStrings->EXCEPTION, \org\allbinary\game\score\RemoteErrorHighScoresSingletonFactory::getInstance_0(), $commonStrings->GET_INSTANCE, $e);
            return \org\allbinary\game\score\RemoteErrorHighScoresSingletonFactory::getInstance_0();
            } else {
                throw $jxN71481;
            }
        }
    }
    public function addHighScore_1($newHighScore) {
        \org\allbinary\game\score\remote\RemoteHighScoresSubmissionProcessorFactory::getInstance_0()->process_3($this, $this->abeClientInformation, $newHighScore);
    }
    public function update_1($hashtable) {
        $this->getList_0()->clear_0();
        $vector = $hashtable->get_1(\org\allbinary\game\score\remote\RemoteHighScoresData::getInstance_0()->HIGH_SCORES);
        if (($vector !== null)) {
            $size = $vector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $highScoreVector = $vector->get_1($index);
                $displayName = $highScoreVector->get_1(0);
                $score = $highScoreVector->get_1(1);
                $longScore = \java\lang\Long::parseLong_1($score);
                $highScore = (new \org\allbinary\game\score\HighScore())->jinit_HighScore_4(-1, $displayName, null, $longScore);
                $this->getList_0()->add_1($highScore);
            }
        } else {
            $NEXT_ELEMENT = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->NEXT)->append_1('Element: ')->toString_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $enumeration = $hashtable->elements_0();
            $nextElement = null;
            while ($this->enumerationUtil->hasMoreElements_1($enumeration)) {
                $nextElement = $this->enumerationUtil->nextElement_1($enumeration);
                $this->logUtil->putF_3((\JR::s($NEXT_ELEMENT) . \JR::str($nextElement)), $this, $commonStrings->PROCESS);
            }
        }
    }
    public function setAscending_1($ascending) {
        $this->ascending = $ascending;
    }
    public function getAscending_0() {
        return $this->ascending;
    }
    public function getSoftwareInformation_0() {
        return $this->softwareInformation;
    }
}

\org\allbinary\game\score\remote\RemoteHighScores::jclinit();

