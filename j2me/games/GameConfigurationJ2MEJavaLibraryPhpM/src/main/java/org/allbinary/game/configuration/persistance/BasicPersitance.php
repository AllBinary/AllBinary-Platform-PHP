<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\persistance;

class BasicPersitance extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $persistanceStrings = null;
    public $platformRecordIdUtil = null;
    public $recordId = null;
    public $valueList = null;
    public $idList = null;
    public static $jci_BasicPersitance = false;

    public static function jclinit() {
        if (self::$jci_BasicPersitance) {
            return;
        }
        self::$jci_BasicPersitance = true;
    }

    public function initFields_BasicPersitance() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->persistanceStrings = \org\allbinary\game\configuration\persistance\PersistanceStrings::getInstance_0();
        $this->platformRecordIdUtil = \org\allbinary\persistance\PlatformRecordIdUtil::getInstance_0();
        $this->valueList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->idList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_BasicPersitance_1($recordId) {
        $this->jinit_Object_0();
        $this->initFields_BasicPersitance();
        $this->recordId = $recordId;
        return $this;
    }
    public function deleteRecoreStore_1($abeClientInformation) {
        \javax\microedition\rms\RecordStore::deleteRecordStore_1($this->getRecordId_1($abeClientInformation));
    }
    public function deleteAll_1($abeClientInformation) {
        $size = $this->idList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $integer = $this->idList->objectArray[$index];
            $this->delete_2($abeClientInformation, \JN::intValue_0($integer));
        }
        $this->clear_0();
    }
    public function delete_2($abeClientInformation, $deleteId) {
        $recordStore = \org\allbinary\game\configuration\persistance\NullRecordStore::$NULL_RECORD_STORE;
        try {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->persistanceStrings->DELETING_WITH_ID)->appendint_1($deleteId)->toString_0(), $this, $this->commonStrings->delete);
            $recordStore = \javax\microedition\rms\RecordStore::openRecordStore_2($this->getRecordId_1($abeClientInformation), true);
            $recordStore->deleteRecord_1($deleteId);
        } catch (\Throwable $jxN69824) {
            $jcN69824 = \JR::caught($jxN69824);
            if (($jcN69824 instanceof \java\lang\Exception)) {
                $e = $jcN69824;
            throw \JR::t($e);
            } else {
                throw $jxN69824;
            }
        } finally {
            if (($recordStore !== null)) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3($this->persistanceStrings->CLOSING_RECORDSTORE, $this, $this->commonStrings->delete);
                $recordStore->closeRecordStore_0();
            }
        }
    }
    public function getRecordId_1($abeClientInformation) {
        return $this->platformRecordIdUtil->getRecordId_2($abeClientInformation, $this->recordId);
    }
    public function getList_0() {
        return $this->valueList;
    }
    public function getIds_0() {
        return $this->idList;
    }
    public function clear_0() {
        $this->valueList->clear_0();
        $this->idList->clear_0();
    }
}

\org\allbinary\game\configuration\persistance\BasicPersitance::jclinit();

