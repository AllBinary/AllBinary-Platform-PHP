<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class InputPersistance extends \org\allbinary\game\configuration\persistance\BasicPersitance {
    public $tsUtil = null;
    public $hashtableUtil = null;
    public static $jci_InputPersistance = false;

    public static function jclinit() {
        if (self::$jci_InputPersistance) {
            return;
        }
        self::$jci_InputPersistance = true;
    }

    public function initFields_InputPersistance() {
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        $this->hashtableUtil = \org\allbinary\util\HashtableUtil::getInstance_0();
        return $this;
    }
    public function jinit_InputPersistance_1($name) {
        $this->jinit_BasicPersitance_1($name);
        $this->initFields_InputPersistance();
        return $this;
    }
    public function loadAll_1($abeClientInformation) {
        $recordStore = \org\allbinary\game\configuration\persistance\NullRecordStore::$NULL_RECORD_STORE;
        try {
            $recordStore = \javax\microedition\rms\RecordStore::openRecordStore_2($this->getRecordId_1($abeClientInformation), true);
            $recordEnum = $recordStore->enumerateRecords_3(\org\allbinary\game\configuration\persistance\NullRecordFilter::$NULL_RECORD_FILTER, \org\allbinary\game\configuration\persistance\NullRecordComparator::$NULL_RECORD_COMPARATOR, true);
            $gameActionInputId = 0;
            $inputId = 0;
            $gameActionInput = null;
            $input = null;
            $hashtable = null;
            $gameKeyFactory = \org\allbinary\game\input\GameKeyMappingFactory::getInstance_0();
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $inputFactory = \org\allbinary\game\input\InputFactory::getInstance_0();
            $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
            $stdUtil = \org\allbinary\logic\StdUtil::getInstance_0();
            $recordAsBytes = null;
            $byteArrayInputStream = null;
            $inputStream = null;
            while ($recordEnum->hasNextElement_0()) {
                $id = $recordEnum->nextRecordId_0();
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $this->logUtil->putF_3($stringBuffer->append_1($this->persistanceStrings->LOADING_ID)->appendint_1($id)->toString_0(), $this, $this->persistanceStrings->LOAD_ALL);
                $recordAsBytes = $this->tsUtil->getRecord_2($recordStore, $id);
                if (($recordAsBytes !== null)) {
                    $byteArrayInputStream = (new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($recordAsBytes);
                    $inputStream = (new \java\io\DataInputStream())->jinit_DataInputStream_1($byteArrayInputStream);
                    $hashtable = $stdUtil->createHashtable_0();
                    $value = 0;
                    while (($inputStream->available_0() > 0)) {
                        $gameActionInputIdAsString = $inputStream->readUTF_0();
                        $value = \java\lang\Integer::parseInt_1($gameActionInputIdAsString);
                        $gameActionInputId = $value;
                        $inputStream->readUTF_0();
                        $value = \java\lang\Integer::parseInt_1($inputStream->readUTF_0());
                        $inputId = $value;
                        $gameActionInput = $gameKeyFactory->getGameKey_1(\JR::i32($gameActionInputId));
                        $input = $inputFactory->getInstanceById_1(\JR::i32($inputId));
                        if (((\JR::same($input, $inputFactory->NO_INPUT)) || ($gameActionInput === null))) {
                            $stringBuffer->delete_2(0, $stringBuffer->length_0());
                            if ((\JR::same($input, $inputFactory->NO_INPUT))) {
                                $stringBuffer->append_1($this->persistanceStrings->ERROR_LOADING_ID);
                                $stringBuffer->appendlong_1($inputId);
                                $stringBuffer->append_1($this->persistanceStrings->GAME_ACTION_INPUT);
                                $stringBuffer->appendlong_1($gameActionInputId);
                                \org\allbinary\logic\communication\log\PreLogUtil::put_3($stringBuffer->toString_0(), $this, $this->persistanceStrings->LOAD_ALL);
                            }
                            if (($gameActionInput === null)) {
                                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                                $stringBuffer->append_1($this->persistanceStrings->ERROR_LOADING);
                                $stringBuffer->appendlong_1($gameActionInputId);
                                $stringBuffer->append_1($this->persistanceStrings->ID);
                                $stringBuffer->appendlong_1($inputId);
                                \org\allbinary\logic\communication\log\PreLogUtil::put_3($stringBuffer->toString_0(), $this, $this->persistanceStrings->LOAD_ALL);
                            }
                        } else {
                        }
                        $hashtable->put_2($input, $gameActionInput);
                    }
                    $this->valueList->add_1($hashtable);
                    $this->idList->add_1($smallIntegerSingletonFactory->getAt_1($id));
                } else {
                }
            }
        } catch (\Throwable $jxN72851) {
            $jcN72851 = \JR::caught($jxN72851);
            if (($jcN72851 instanceof \java\lang\Exception)) {
                $e = $jcN72851;
            throw \JR::t($e);
            } else {
                throw $jxN72851;
            }
        } finally {
            if (($recordStore !== null)) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3($this->persistanceStrings->CLOSING_RECORDSTORE, $this, $this->persistanceStrings->LOAD_ALL);
                $recordStore->closeRecordStore_0();
            }
        }
    }
    public function save_2($abeClientInformation, $hashtable) {
        $recordStore = \org\allbinary\game\configuration\persistance\NullRecordStore::$NULL_RECORD_STORE;
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            \org\allbinary\logic\communication\log\PreLogUtil::put_3($stringBuffer->append_1($this->persistanceStrings->SAVING)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($hashtable))->toString_0(), $this, $this->commonStrings->SAVE);
            $recordStore = \javax\microedition\rms\RecordStore::openRecordStore_2($this->getRecordId_1($abeClientInformation), true);
            $byteArrayOutputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
            $outputStream = (new \java\io\DataOutputStream())->jinit_DataOutputStream_1($byteArrayOutputStream);
            $gameActionInput = null;
            $list = null;
            $input = null;
            $savedGameBytes = null;
            $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
            $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
            $inputObjectArray = $this->hashtableUtil->getKeysAsArray_1($hashtable);
            $size = \count($inputObjectArray);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $gameActionInput = $inputObjectArray[$index];
                $list = $hashtable->get_1($inputObjectArray[$index]);
                $index2 = 0;
                for (; ($index2 < $list->size_0()); $index2 = \JR::i32($index2 + 1)) {
                    $gameActionInputIdAsString = \JV::toString_0($smallIntegerSingletonFactory->getAt_1($gameActionInput->getId_0()));
                    $outputStream->writeUTF_1($gameActionInputIdAsString);
                    $outputStream->writeUTF_1($commonSeps->EQUALS);
                    $input = $list->objectArray[$index2];
                    $inputIdAsString = \JV::toString_0($smallIntegerSingletonFactory->getAt_1($input->getId_0()));
                    $outputStream->writeUTF_1($inputIdAsString);
                }
            }
            $savedGameBytes = $byteArrayOutputStream->toByteArray_0();
            $recordStore->addRecord_3($savedGameBytes, 0, \count($savedGameBytes));
        } catch (\Throwable $jxN75370) {
            $jcN75370 = \JR::caught($jxN75370);
            if (($jcN75370 instanceof \java\lang\Exception)) {
                $e = $jcN75370;
            throw \JR::t($e);
            } else {
                throw $jxN75370;
            }
        } finally {
            if (($recordStore !== null)) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3($this->persistanceStrings->CLOSING_RECORDSTORE, $this, $this->commonStrings->SAVE);
                $recordStore->closeRecordStore_0();
            }
        }
    }
}

\org\allbinary\game\input\InputPersistance::jclinit();

