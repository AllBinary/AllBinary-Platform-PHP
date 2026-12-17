<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScoreNamePersistanceSingleton extends \java\lang\Object_ {
    public $logUtil = null;
    public $tsUtil = null;
    public $commonStrings = null;
    public $platformRecordIdUtil = null;
    public $RECORD_ID = null;
    public $name = null;
    public $nameBasicArrayList = null;
    public static $jci_HighScoreNamePersistanceSingleton = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_HighScoreNamePersistanceSingleton) {
            return;
        }
        self::$jci_HighScoreNamePersistanceSingleton = true;
        self::$SINGLETON = (new \org\allbinary\game\score\HighScoreNamePersistanceSingleton())->jinit_HighScoreNamePersistanceSingleton_0();
    }

    public function initFields_HighScoreNamePersistanceSingleton() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->platformRecordIdUtil = \org\allbinary\persistance\PlatformRecordIdUtil::getInstance_0();
        $this->RECORD_ID = '_SN';
        $this->name = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->nameBasicArrayList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_HighScoreNamePersistanceSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_HighScoreNamePersistanceSingleton();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function clear_0() {
        $this->name = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function deleteAll_2($abeClientInformation, $gameInfo) {
        $size = $this->nameBasicArrayList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $integer = $this->nameBasicArrayList->objectArray[$index];
            $this->delete_3($abeClientInformation, $gameInfo, \JN::intValue_0($integer));
        }
        $this->clear_0();
    }
    public function getRecordId_1($abeClientInformation) {
        return $this->platformRecordIdUtil->getRecordId_2($abeClientInformation, $this->RECORD_ID);
    }
    public function delete_3($abeClientInformation, $gameInfo, $deleteId) {
        $recordStore = \org\allbinary\game\configuration\persistance\NullRecordStore::$NULL_RECORD_STORE;
        try {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Deleting: ')->appendint_1($deleteId)->toString_0(), $this, $this->commonStrings->delete);
            $recordStore = \javax\microedition\rms\RecordStore::openRecordStore_2($this->getRecordId_1($abeClientInformation), true);
            $recordStore->deleteRecord_1($deleteId);
        } catch (\Throwable $jxN73305) {
            $jcN73305 = \JR::caught($jxN73305);
            if (($jcN73305 instanceof \java\lang\Exception)) {
                $e = $jcN73305;
            throw \JR::t($e);
            } else {
                throw $jxN73305;
            }
        } finally {
            if (($recordStore !== null)) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3('Closing RecordStore', $this, $this->commonStrings->delete);
                $recordStore->closeRecordStore_0();
            }
        }
    }
    public function getIds_0() {
        return $this->nameBasicArrayList;
    }
    public function load_2($abeClientInformation, $gameInfo) {
        $recordStore = \org\allbinary\game\configuration\persistance\NullRecordStore::$NULL_RECORD_STORE;
        try {
            if ((\JR::same($this->name, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING))) {
                $LOADING_ID = 'Loading id: ';
                $recordStore = \javax\microedition\rms\RecordStore::openRecordStore_2($this->getRecordId_1($abeClientInformation), true);
                $recordEnum = $recordStore->enumerateRecords_3(\org\allbinary\game\configuration\persistance\NullRecordFilter::$NULL_RECORD_FILTER, \org\allbinary\game\configuration\persistance\NullRecordComparator::$NULL_RECORD_COMPARATOR, true);
                $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
                $recordAsBytes = null;
                $byteArrayInputStream = null;
                $inputStream = null;
                while ($recordEnum->hasNextElement_0()) {
                    $id = $recordEnum->nextRecordId_0();
                    $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($LOADING_ID)->appendint_1($id)->toString_0(), $this, $this->commonStrings->LOAD);
                    $recordAsBytes = $this->tsUtil->getRecord_2($recordStore, $id);
                    $byteArrayInputStream = (new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($recordAsBytes);
                    $inputStream = (new \java\io\DataInputStream())->jinit_DataInputStream_1($byteArrayInputStream);
                    while (($inputStream->available_0() > 0)) {
                        $this->name = $inputStream->readUTF_0();
                    }
                    $this->nameBasicArrayList->add_1($smallIntegerSingletonFactory->getAt_1($id));
                }
            }
        } catch (\Throwable $jxN73854) {
            $jcN73854 = \JR::caught($jxN73854);
            if (($jcN73854 instanceof \java\lang\Exception)) {
                $e = $jcN73854;
            $this->save_3($abeClientInformation, $gameInfo, $this->name);
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonStrings->EXCEPTION_LABEL)->append_1(\org\allbinary\logic\java\exception\ExceptionUtil::getInstance_0()->getStackTrace_1($e))->toString_0(), $this, $this->commonStrings->LOAD);
            } else {
                throw $jxN73854;
            }
        } finally {
            try {
                if (($recordStore !== null)) {
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3('Closing RecordStore', $this, $this->commonStrings->LOAD);
                    $recordStore->closeRecordStore_0();
                }
            } catch (\Throwable $jxN73862) {
                $jcN73862 = \JR::caught($jxN73862);
                if (($jcN73862 instanceof \javax\microedition\rms\RecordStoreException)) {
                    $e = $jcN73862;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->LOAD, $e);
                } else {
                    throw $jxN73862;
                }
            }
        }
        return $this->name;
    }
    public function save_3($abeClientInformation, $gameInfo, $name) {
        $recordStore = \org\allbinary\game\configuration\persistance\NullRecordStore::$NULL_RECORD_STORE;
        try {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Saving: ')->append_1($name)->toString_0(), $this, $this->commonStrings->SAVE);
            $recordStore = \javax\microedition\rms\RecordStore::openRecordStore_2($this->getRecordId_1($abeClientInformation), true);
            $byteArrayOutputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            $outputStream = (new \java\io\DataOutputStream())->jinit_DataOutputStream_1($byteArrayOutputStream);
            $outputStream->writeUTF_1($name);
            $savedGameBytes = $byteArrayOutputStream->toByteArray_0();
            $recordStore->addRecord_3($savedGameBytes, 0, \count($savedGameBytes));
            $this->name = $name;
        } catch (\Throwable $jxN75264) {
            $jcN75264 = \JR::caught($jxN75264);
            if (($jcN75264 instanceof \java\lang\Exception)) {
                $e = $jcN75264;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->SAVE, $e);
            } else {
                throw $jxN75264;
            }
        } finally {
            try {
                if (($recordStore !== null)) {
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3('Closing RecordStore', $this, $this->commonStrings->SAVE);
                    $recordStore->closeRecordStore_0();
                }
            } catch (\Throwable $jxN75272) {
                $jcN75272 = \JR::caught($jxN75272);
                if (($jcN75272 instanceof \javax\microedition\rms\RecordStoreException)) {
                    $e = $jcN75272;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->SAVE, $e);
                } else {
                    throw $jxN75272;
                }
            }
        }
    }
}

\org\allbinary\game\score\HighScoreNamePersistanceSingleton::jclinit();

