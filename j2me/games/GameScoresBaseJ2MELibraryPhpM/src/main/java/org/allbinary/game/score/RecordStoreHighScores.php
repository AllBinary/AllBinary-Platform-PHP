<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class RecordStoreHighScores extends \org\allbinary\game\score\HighScores {
    public $logUtil = null;
    public $commonStrings = null;
    public $platformRecordIdUtil = null;
    public $tsUtil = null;
    public $RECORD_ID = null;
    public $MAXHIGHSCORES = 0;
    public $gameInfo = null;
    public $abeClientInformation = null;
    public $recordComparatorInterface = null;
    public static $jci_RecordStoreHighScores = false;
    public static $hashTable = null;

    public static function jclinit() {
        if (self::$jci_RecordStoreHighScores) {
            return;
        }
        self::$jci_RecordStoreHighScores = true;
        self::$hashTable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
    }

    public function initFields_RecordStoreHighScores() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->platformRecordIdUtil = \org\allbinary\persistance\PlatformRecordIdUtil::getInstance_0();
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        $this->RECORD_ID = '_HS';
        $this->MAXHIGHSCORES = 100;
        return $this;
    }
    public function jinit_RecordStoreHighScores_6($abeClientInformation, $gameInfo, $name, $heading, $columnTwoHeading, $recordComparatorInterface) {
        $this->jinit_HighScores_3($name, $heading, $columnTwoHeading);
        $this->initFields_RecordStoreHighScores();
        $this->abeClientInformation = $abeClientInformation;
        $this->gameInfo = $gameInfo;
        $this->recordComparatorInterface = $recordComparatorInterface;
        $this->load_0();
        return $this;
    }
    public static function getInstance_6($abeClientInformation, $gameInfo, $highScoreName, $heading, $columnTwoHeading, $recordComparatorInterface) {
        $highScoresCanBeNull = self::$hashTable->get_1($highScoreName);
        if (($highScoresCanBeNull === null)) {
            $highScores = (new \org\allbinary\game\score\RecordStoreHighScores())->jinit_RecordStoreHighScores_6($abeClientInformation, $gameInfo, $highScoreName, $heading, $columnTwoHeading, $recordComparatorInterface);
            self::$hashTable->put_2($highScores->getName_0(), $highScores);
            return $highScores;
        }
        return $highScoresCanBeNull;
    }
    public function getRecordId_1($abeClientInformation) {
        return $this->platformRecordIdUtil->getRecordId_2($abeClientInformation, (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->UNDERSCORE)->append_1($this->getName_0())->append_1($this->RECORD_ID)->toString_0());
    }
    public function addHighScore_1($newHighScore) {
        $recordStore = \org\allbinary\game\configuration\persistance\NullRecordStore::$NULL_RECORD_STORE;
        try {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Adding HighScore: ')->appendlong_1($newHighScore->getScore_0())->toString_0(), $this, $this->commonStrings->ADD);
            if ($this->isTooManyHighScores_0()) {
                $this->logUtil->putF_3('Removing Lowest Score', $this, $this->commonStrings->ADD);
                $this->removeLowestHighScore_0();
            }
            $recordStore = \javax\microedition\rms\RecordStore::openRecordStore_2($this->getRecordId_1($this->abeClientInformation), true);
            $highScoreBytes = $newHighScore->getAsBytes_0();
            $recordId = $recordStore->addRecord_3($highScoreBytes, 0, \count($highScoreBytes));
            $this->load_0();
        } catch (\Throwable $jxN74210) {
            $jcN74210 = \JR::caught($jxN74210);
            if (($jcN74210 instanceof \javax\microedition\rms\RecordStoreException)) {
                $e = $jcN74210;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->ADD, $e);
            } else if (($jcN74210 instanceof \java\io\IOException)) {
                $e = $jcN74210;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->ADD, $e);
            } else if (($jcN74210 instanceof \java\lang\Exception)) {
                $e = $jcN74210;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->ADD, $e);
            } else {
                throw $jxN74210;
            }
        } finally {
            try {
                if (($recordStore !== null)) {
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3('Closing RecordStore', $this, $this->commonStrings->ADD);
                    $recordStore->closeRecordStore_0();
                }
            } catch (\Throwable $jxN74218) {
                $jcN74218 = \JR::caught($jxN74218);
                if (($jcN74218 instanceof \javax\microedition\rms\RecordStoreException)) {
                    $e = $jcN74218;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->ADD, $e);
                } else {
                    throw $jxN74218;
                }
            }
        }
    }
    public function removeLowestHighScore_0() {
        $recordStore = \org\allbinary\game\configuration\persistance\NullRecordStore::$NULL_RECORD_STORE;
        try {
            $recordStore = \javax\microedition\rms\RecordStore::openRecordStore_2($this->getRecordId_1($this->abeClientInformation), true);
            $recordEnum = $recordStore->enumerateRecords_3(\org\allbinary\game\configuration\persistance\NullRecordFilter::$NULL_RECORD_FILTER, \org\allbinary\game\configuration\persistance\NullRecordComparator::$NULL_RECORD_COMPARATOR, true);
            $scoreComparator = ($this->recordComparatorInterface);
            $bestHighScore = (new \org\allbinary\game\score\HighScore())->jinit_HighScore_4(-1, 'none', \org\allbinary\game\GameInfo::$NONE, $scoreComparator->getBestScore_0());
            $recordAsBytes = null;
            $byteArrayInputStream = null;
            $inputStream = null;
            while ($recordEnum->hasNextElement_0()) {
                $id = $recordEnum->nextRecordId_0();
                $recordAsBytes = $this->tsUtil->getRecord_2($recordStore, $id);
                if (($recordAsBytes !== null)) {
                    $byteArrayInputStream = (new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($recordAsBytes);
                    $inputStream = (new \java\io\DataInputStream())->jinit_DataInputStream_1($byteArrayInputStream);
                    $name = $inputStream->readUTF_0();
                    $nextScore = $inputStream->readLong_0();
                    $nextCurrentHighScore = (new \org\allbinary\game\score\HighScore())->jinit_HighScore_4($id, $name, \org\allbinary\game\GameInfo::$NONE, $nextScore);
                    if (($this->recordComparatorInterface->compare_2($nextCurrentHighScore->getAsBytes_0(), $bestHighScore->getAsBytes_0()) == \javax\microedition\rms\RecordComparator_jstatics::$FOLLOWS)) {
                        $bestHighScore = $nextCurrentHighScore;
                    }
                }
            }
            if (($bestHighScore->getId_0() != -1)) {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Removing Lowest HighScore: ')->appendlong_1($bestHighScore->getScore_0())->toString_0(), $this, $this->commonStrings->LOAD);
                $recordStore->deleteRecord_1($bestHighScore->getId_0());
            }
        } catch (\Throwable $jxN75293) {
            $jcN75293 = \JR::caught($jxN75293);
            if (($jcN75293 instanceof \javax\microedition\rms\RecordStoreException)) {
                $e = $jcN75293;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'removeLowestHighScore', $e);
            } else if (($jcN75293 instanceof \java\lang\Exception)) {
                $e = $jcN75293;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'removeLowestHighScore', $e);
            } else {
                throw $jxN75293;
            }
        } finally {
            try {
                if (($recordStore !== null)) {
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3('Closing RecordStore', $this, 'removeLowestHighScore');
                    $recordStore->closeRecordStore_0();
                }
            } catch (\Throwable $jxN75301) {
                $jcN75301 = \JR::caught($jxN75301);
                if (($jcN75301 instanceof \javax\microedition\rms\RecordStoreException)) {
                    $e = $jcN75301;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'removeLowestHighScore', $e);
                } else {
                    throw $jxN75301;
                }
            }
        }
    }
    public function load_0() {
        $recordStore = \org\allbinary\game\configuration\persistance\NullRecordStore::$NULL_RECORD_STORE;
        try {
            $recordStore = \javax\microedition\rms\RecordStore::openRecordStore_2($this->getRecordId_1($this->abeClientInformation), true);
            $this->setList_1((new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
            $recordEnum = $recordStore->enumerateRecords_3(\org\allbinary\game\configuration\persistance\NullRecordFilter::$NULL_RECORD_FILTER, \org\allbinary\game\configuration\persistance\NullRecordComparator::$NULL_RECORD_COMPARATOR, true);
            $recordAsBytes = null;
            $byteArrayInputStream = null;
            $inputStream = null;
            while ($recordEnum->hasNextElement_0()) {
                $id = $recordEnum->nextRecordId_0();
                $recordAsBytes = $this->tsUtil->getRecord_2($recordStore, $id);
                if (($recordAsBytes !== null)) {
                    $byteArrayInputStream = (new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($recordAsBytes);
                    $inputStream = (new \java\io\DataInputStream())->jinit_DataInputStream_1($byteArrayInputStream);
                    try {
                        $name = $inputStream->readUTF_0();
                        $score = $inputStream->readLong_0();
                        $newHighScore = (new \org\allbinary\game\score\HighScore())->jinit_HighScore_4($id, $name, \org\allbinary\game\GameInfo::$NONE, $score);
                        $list = $this->getList_0();
                        $size = $list->size_0();
                        $lastIndex = $size;
                        $index = 0;
                        for (; ($index < $size); $index = \JR::i32($index + 1)) {
                            $highScore = $list->objectArray[$index];
                            if (($this->recordComparatorInterface->compare_2($newHighScore->getAsBytes_0(), $highScore->getAsBytes_0()) == \javax\microedition\rms\RecordComparator_jstatics::$PRECEDES)) {
                                $lastIndex = $index;
                                break;
                            }
                        }
                        $list->addAt_2($lastIndex, $newHighScore);
                    } catch (\Throwable $jxN77576) {
                        $jcN77576 = \JR::caught($jxN77576);
                        if (($jcN77576 instanceof \java\io\EOFException)) {
                            $e = $jcN77576;
                        $this->logUtil->put_4('EOF', $this, $this->commonStrings->LOAD, $e);
                        throw \JR::t($e);
                        } else {
                            throw $jxN77576;
                        }
                    }
                }
            }
        } catch (\Throwable $jxN76857) {
            $jcN76857 = \JR::caught($jxN76857);
            if (($jcN76857 instanceof \javax\microedition\rms\RecordStoreNotFoundException)) {
                $e = $jcN76857;
            $this->logUtil->put_4('No High Scores', $this, $this->commonStrings->LOAD, $e);
            } else if (($jcN76857 instanceof \javax\microedition\rms\RecordStoreException)) {
                $e = $jcN76857;
            $this->logUtil->put_4($this->commonStrings->UNKNOWN, $this, $this->commonStrings->LOAD, $e);
            } else if (($jcN76857 instanceof \java\io\IOException)) {
                $e = $jcN76857;
            $this->logUtil->put_4($this->commonStrings->UNKNOWN, $this, $this->commonStrings->LOAD, $e);
            } else if (($jcN76857 instanceof \java\lang\Exception)) {
                $e = $jcN76857;
            $this->logUtil->put_4($this->commonStrings->UNKNOWN, $this, $this->commonStrings->LOAD, $e);
            } else {
                throw $jxN76857;
            }
        } finally {
            try {
                if (($recordStore !== null)) {
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3('Closing RecordStore', $this, $this->commonStrings->LOAD);
                    $recordStore->closeRecordStore_0();
                }
            } catch (\Throwable $jxN76865) {
                $jcN76865 = \JR::caught($jxN76865);
                if (($jcN76865 instanceof \javax\microedition\rms\RecordStoreException)) {
                    $e = $jcN76865;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->LOAD, $e);
                } else {
                    throw $jxN76865;
                }
            }
        }
    }
    public function isTooManyHighScores_0() {
        if ((($this->getList_0() !== null) && ($this->getList_0()->size_0() < $this->MAXHIGHSCORES))) {
            return false;
        } else {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('HighScores RecordStore Max Reached: ')->appendint_1($this->MAXHIGHSCORES)->toString_0(), $this, 'isTooManyHighScores');
            return true;
        }
    }
    public function isBestScore_1($newHighScore) {
        try {
            if ((!$this->isTooManyHighScores_0())) {
                $this->logUtil->putF_3('Slot Available for a High Score', $this, 'isBestScore');
                return true;
            } else {
                $list = $this->getList_0();
                $size = $list->size_0();
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $highScore = $list->objectArray[$index];
                    if (($this->recordComparatorInterface->compare_2($newHighScore->getAsBytes_0(), $highScore->getAsBytes_0()) == \javax\microedition\rms\RecordComparator_jstatics::$FOLLOWS)) {
                        $this->logUtil->putF_3('Obtained a High Score', $this, 'isBestScore');
                        return true;
                    }
                }
            }
            $this->logUtil->putF_3('Not a High Score', $this, 'isBestScore');
            return false;
        } catch (\Throwable $jxN78986) {
            $jcN78986 = \JR::caught($jxN78986);
            if (($jcN78986 instanceof \java\lang\Exception)) {
                $e = $jcN78986;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->ADD, $e);
            throw \JR::t($e);
            } else {
                throw $jxN78986;
            }
        }
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(parent::toString_0());
        $list = $this->getList_0();
        $size = $list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $highScore = $list->objectArray[$index];
            $stringBuffer->append_1($highScore->getScoreString_0());
            $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COMMA_SEP);
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\score\RecordStoreHighScores::jclinit();

