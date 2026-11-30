<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class InputPersistance extends \org\allbinary\game\configuration\persistance\BasicPersitance {
    public $hashtableUtil = null;
    public static $jci_InputPersistance = false;

    public static function jclinit() {
        if (self::$jci_InputPersistance) {
            return;
        }
        self::$jci_InputPersistance = true;
    }

    public function initFields_InputPersistance() {
        $this->hashtableUtil = \org\allbinary\util\HashtableUtil::getInstance_0();
        return $this;
    }
    public function jinit_InputPersistance_1($name) {
        $this->jinit_BasicPersitance_1($name);
        $this->initFields_InputPersistance();
        return $this;
    }
    public function loadAll_1($abeClientInformation) {
        $recordStore = \javax\microedition\rms\RecordStore::openRecordStore_2($this->getRecordId_1($abeClientInformation), true);
        $recordEnum = $recordStore->enumerateRecords_3(\org\allbinary\game\configuration\persistance\NullRecordFilter::$NULL_RECORD_FILTER, \org\allbinary\game\configuration\persistance\NullRecordComparator::$NULL_RECORD_COMPARATOR, true);
        $hashtable = null;
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
        $id = 0;
        while ($recordEnum->hasNextElement_0()) {
            $id = $recordEnum->nextRecordId_0();
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            $this->logUtil->putF_3($stringBuffer->append_1($this->persistanceStrings->LOADING_ID)->appendint_1($id)->toString_0(), $this, $this->persistanceStrings->LOAD_ALL);
            $hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
            $this->valueList->add_1($hashtable);
            $this->idList->add_1($smallIntegerSingletonFactory->getAt_1($id));
        }
        $recordStore->closeRecordStore_0();
    }
    public function save_2($abeClientInformation, $hashtable) {
        \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->persistanceStrings->NOT_SAVING)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($hashtable))->toString_0(), $this, $this->commonStrings->SAVE);
        $recordStore = \javax\microedition\rms\RecordStore::openRecordStore_2($this->getRecordId_1($abeClientInformation), true);
        $gameActionInput = null;
        $list = null;
        $input = null;
        $inputObjectArray = $this->hashtableUtil->getKeysAsArray_1($hashtable);
        $size = \count($inputObjectArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $gameActionInput = $inputObjectArray[$index];
            $list = $hashtable->get_1($inputObjectArray[$index]);
            $index2 = 0;
            for (; ($index2 < $list->size_0()); $index2 = \JR::i32($index2 + 1)) {
                $input = $list->get_1($index2);
            }
        }
        $recordStore->closeRecordStore_0();
    }
}

\org\allbinary\game\input\InputPersistance::jclinit();

