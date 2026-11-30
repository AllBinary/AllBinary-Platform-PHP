<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\money\payment\transaction;

class TransactionEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionEntityInterface {
    public $logUtil = null;
    public $tableName = null;
    public static $jci_TransactionEntity = false;

    public static function jclinit() {
        if (self::$jci_TransactionEntity) {
            return;
        }
        self::$jci_TransactionEntity = true;
    }

    public function initFields_TransactionEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tableName = 'vtrans';
        return $this;
    }
    public function jinit_TransactionEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_TransactionEntity();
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
        } catch (\Throwable $jxN75006) {
            $jcN75006 = \JR::caught($jxN75006);
            if (($jcN75006 instanceof \java\lang\Exception)) {
                $e = $jcN75006;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'remove', $e);
            }
            } else {
                throw $jxN75006;
            }
        }
    }
    public function add_3($userName, $orderNumber, $paymentTransactionInterface) {
        try {
            $values = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $values->add_1($orderNumber);
            $values->add_1($userName);
            $values->addAllList_1($paymentTransactionInterface->toVector_0());
            $calendar = \java\util\Calendar::getInstance_0();
            $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
            $values->add_1($time);
            $values->add_1($time);
            parent::insert_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'add');
            }
        } catch (\Throwable $jxN75530) {
            $jcN75530 = \JR::caught($jxN75530);
            if (($jcN75530 instanceof \java\lang\Exception)) {
                $e = $jcN75530;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'add', $e);
            }
            } else {
                throw $jxN75530;
            }
        }
    }
    public function createTableStatement_0() {
        $paymentTransactionKeysFactory = \org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionKeysFactory::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE);
        $stringBuffer->append_1($this->tableName);
        $stringBuffer->append_1($this->sqlStrings->START);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\UserData::$USERNAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->TRXTYPE))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->TENDER))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->ACCT))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->EXPDATE))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->AMT))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->AUTHCODE))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->MICR))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->CHECKNUM))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->NAME))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->STREET))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->CITY))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->STATE))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->ZIP))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->DL))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->EMAIL))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->COMMENT1))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->COMMENT2))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->ORIGID))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->PONUM))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->DESC))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->DESC1TO4))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->INVNUM))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->SHIPTOZIP))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->SWIPE))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->TAXAMT))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->COMMCARD))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->DUTYAMT))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->FREIGHTAMT))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->ORDERDATE))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->TAXEXEMPT))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->COUNTRYCODE))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->CUSTCODE))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->CVV2))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->ABA))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->ACCTTYPE))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->DISCOUNT))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->FIRSTNAME))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->LASTNAME))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->SHIPFROMZIP))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->PRENOTE))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->CHKTYPE))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->DOB))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->PHONENUM))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->SS))->append_1(' VARCHAR(30) NOT NULL,')->append_1(\JV::toString_0($paymentTransactionKeysFactory->COMPANYNAME))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->COUNTRY))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->SHIPTOCITY))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->SHIPTOFIRSTNAME))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->SHIPTOLASTNAME))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->SHIPTOSTATE))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->SHIPTOSTREET))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->SPECIAL1))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->SPECIAL2))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\JV::toString_0($paymentTransactionKeysFactory->SPECIAL3))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($this->sqlStrings->PRIMARY_KEY)->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID)->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
}

\org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionEntity::jclinit();

