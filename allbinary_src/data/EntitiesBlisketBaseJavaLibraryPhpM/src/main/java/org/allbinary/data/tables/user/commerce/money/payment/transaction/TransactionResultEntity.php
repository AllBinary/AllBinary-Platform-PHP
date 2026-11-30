<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\money\payment\transaction;

class TransactionResultEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionResultEntityInterface {
    public $logUtil = null;
    public $tableName = null;
    public static $jci_TransactionResultEntity = false;

    public static function jclinit() {
        if (self::$jci_TransactionResultEntity) {
            return;
        }
        self::$jci_TransactionResultEntity = true;
    }

    public function initFields_TransactionResultEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tableName = 'vresults';
        return $this;
    }
    public function jinit_TransactionResultEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_TransactionResultEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function remove_2($userName, $orderNumber) {
        try {
            $whereHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $whereHashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID, $orderNumber);
            $whereHashMap->put_2(\org\allbinary\business\user\UserData::$USERNAME, $userName);
            parent::deleteWhere_1($whereHashMap);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'remove');
            }
        } catch (\Throwable $jxN74423) {
            $jcN74423 = \JR::caught($jxN74423);
            if (($jcN74423 instanceof \java\lang\Exception)) {
                $e = $jcN74423;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'remove', $e);
            }
            } else {
                throw $jxN74423;
            }
        }
    }
    public function add_3($userName, $orderNumber, $transactionResultInterface) {
        try {
            $values = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $values->add_1($orderNumber);
            $values->add_1($userName);
            $values->addAllList_1($transactionResultInterface->getValues_0());
            $calendar = \java\util\Calendar::getInstance_0();
            $time = \JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0()));
            $values->add_1($time);
            $values->add_1($time);
            parent::insert_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'add');
            }
        } catch (\Throwable $jxN74947) {
            $jcN74947 = \JR::caught($jxN74947);
            if (($jcN74947 instanceof \java\lang\Exception)) {
                $e = $jcN74947;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'add', $e);
            }
            } else {
                throw $jxN74947;
            }
        }
    }
    public function getTransactionResultInterface_1($orderNumber) {
        try {
            $resultHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $updateKeyAndValue = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $updateKeyAndValue->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID, $orderNumber);
            $resultHashMap = parent::getRow_1($updateKeyAndValue);
            if (($resultHashMap !== null)) {
                $transactionResult = (new \org\allbinary\business\user\commerce\money\payment\gateway\transaction\TransactionResult())->jinit_TransactionResult_1($resultHashMap);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'getTransactionResultInterface');
                }
                return $transactionResult;
            } else {
                return null;
            }
        } catch (\Throwable $jxN75642) {
            $jcN75642 = \JR::caught($jxN75642);
            if (($jcN75642 instanceof \java\lang\Exception)) {
                $e = $jcN75642;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'getTransactionResultInterface', $e);
            }
            return null;
            } else {
                throw $jxN75642;
            }
        }
    }
    public function createTableStatement_0() {
        $paymentTransactionKeysFactory = \org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE)->append_1($this->tableName)->append_1($this->sqlStrings->START)->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\UserData::$USERNAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0($paymentTransactionKeysFactory->RESULT))->append_1($this->sqlTypeStrings->MAX_INT_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->PNREF))->append_1($this->sqlTypeStrings->TWELVE_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0($paymentTransactionKeysFactory->RESPMSG))->append_1($this->sqlTypeStrings->BLOB_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->AUTHCODE))->append_1($this->sqlTypeStrings->SIX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->AVSADDR))->append_1($this->sqlTypeStrings->ONE_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0($paymentTransactionKeysFactory->AVSZIP))->append_1($this->sqlTypeStrings->ONE_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->ORIGRESULT))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->STATUS))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0($paymentTransactionKeysFactory->FRAUDCODE))->append_1($this->sqlTypeStrings->TWO_INT_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0($paymentTransactionKeysFactory->FRAUDMSG))->append_1($this->sqlTypeStrings->MAX_INT_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0($paymentTransactionKeysFactory->ERRCODE))->append_1($this->sqlTypeStrings->MAX_INT_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0($paymentTransactionKeysFactory->SCORE))->append_1($this->sqlTypeStrings->THREE_INT_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0($paymentTransactionKeysFactory->REASON1))->append_1($this->sqlTypeStrings->FOUR_INT_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->REASON2))->append_1($this->sqlTypeStrings->FOUR_INT_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->REASON3));
        $stringBuffer->append_1($this->sqlTypeStrings->FOUR_INT_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION1))->append_1($this->sqlTypeStrings->FOUR_INT_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION2))->append_1($this->sqlTypeStrings->FOUR_INT_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION3))->append_1($this->sqlTypeStrings->FOUR_INT_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION4))->append_1($this->sqlTypeStrings->FOUR_INT_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION5))->append_1($this->sqlTypeStrings->FOUR_INT_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION6))->append_1($this->sqlTypeStrings->FOUR_INT_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->EXCEPTION7))->append_1($this->sqlTypeStrings->FOUR_INT_NOT_NULL)->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($this->sqlStrings->PRIMARY_KEY)->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID)->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
}

\org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionResultEntity::jclinit();

