<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\money\payment;

class PaymentEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\user\commerce\money\payment\PaymentEntityInterface {
    public $logUtil = null;
    public $tableName = null;
    public static $jci_PaymentEntity = false;

    public static function jclinit() {
        if (self::$jci_PaymentEntity) {
            return;
        }
        self::$jci_PaymentEntity = true;
    }

    public function initFields_PaymentEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tableName = 'payment';
        return $this;
    }
    public function jinit_PaymentEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_PaymentEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function getLastId_1($userName) {
        return parent::getLargestIntegerInColumnWhere_3(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ID, \org\allbinary\business\user\UserData::$USERNAME, $userName);
    }
    public function setDefault_2($userName, $index) {
        try {
            $updateKeyAndValue = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $whereKeyAndValue = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $whereKeyAndValue->put_2(\org\allbinary\business\user\UserData::$USERNAME, $userName);
            $paymentInterface = $this->getDefault_1($userName);
            if (($paymentInterface !== null)) {
                $updateKeyAndValue->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->DEFAULT, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
                $whereKeyAndValue->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ID, $paymentInterface->getId_0());
                parent::updateWhere_2($whereKeyAndValue, $updateKeyAndValue);
            }
            $updateKeyAndValue->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->DEFAULT, \org\allbinary\business\entry\EntryData::getInstance_0()->DEFAULT);
            $whereKeyAndValue->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ID, \JN::toString_0($index));
            parent::updateWhere_2($whereKeyAndValue, $updateKeyAndValue);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'setDefault');
            }
        } catch (\Throwable $jxN75784) {
            $jcN75784 = \JR::caught($jxN75784);
            if (($jcN75784 instanceof \java\lang\Exception)) {
                $e = $jcN75784;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'setDefault', $e);
            }
            } else {
                throw $jxN75784;
            }
        }
    }
    public function get_1($userName) {
        try {
            $paymentVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $keyAndValue = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $keyAndValue->put_2(\org\allbinary\business\user\UserData::$USERNAME, $userName);
            $paymentList = parent::getRows_1($keyAndValue);
            $size = $paymentList->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $paymentHashMap = $paymentList->get_1($index);
                $payment = (new \org\allbinary\business\user\commerce\money\payment\Payment())->jinit_Payment_1($paymentHashMap);
                if (($payment !== null)) {
                    $paymentVector->add_1($payment);
                }
            }
            return $paymentVector;
        } catch (\Throwable $jxN76674) {
            $jcN76674 = \JR::caught($jxN76674);
            if (($jcN76674 instanceof \java\lang\Exception)) {
                $e = $jcN76674;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->GET, $e);
            }
            return null;
            } else {
                throw $jxN76674;
            }
        }
    }
    public function getDefault_1($userName) {
        try {
            $paymentHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $updateKeyAndValue = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $updateKeyAndValue->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->DEFAULT, \org\allbinary\business\entry\EntryData::getInstance_0()->DEFAULT);
            $updateKeyAndValue->put_2(\org\allbinary\business\user\UserData::$USERNAME, $userName);
            $paymentHashMap = parent::getRow_1($updateKeyAndValue);
            if (($paymentHashMap !== null)) {
                $payment = (new \org\allbinary\business\user\commerce\money\payment\Payment())->jinit_Payment_1($paymentHashMap);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'getDefault');
                }
                return $payment;
            } else {
                return null;
            }
        } catch (\Throwable $jxN77403) {
            $jcN77403 = \JR::caught($jxN77403);
            if (($jcN77403 instanceof \java\lang\Exception)) {
                $e = $jcN77403;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'getDefault', $e);
            }
            return null;
            } else {
                throw $jxN77403;
            }
        }
    }
    public function remove_2($userName, $index) {
        try {
            $whereHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $whereHashMap->put_2(\org\allbinary\business\user\UserData::$USERNAME, $userName);
            $whereHashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ID, \JN::toString_0($index));
            parent::deleteWhere_1($whereHashMap);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'remove');
            }
        } catch (\Throwable $jxN78113) {
            $jcN78113 = \JR::caught($jxN78113);
            if (($jcN78113 instanceof \java\lang\Exception)) {
                $e = $jcN78113;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'remove', $e);
            }
            } else {
                throw $jxN78113;
            }
        }
    }
    public function add_2($userName, $paymentInterface) {
        try {
            $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $vector->add_1((new \org\allbinary\data\generator\PaymentIdGenerator())->jinit_PaymentIdGenerator_0()->getNext_0());
            $vector->add_1($userName);
            $vector->add_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $vector->add_1($paymentInterface->getName_0());
            $vector->add_1($paymentInterface->getType_0());
            $vector->add_1($paymentInterface->getExpiration_0());
            $random = (new \java\util\Random())->jinit_Random_0()->nextInt_1(\org\allbinary\logic\control\crypt\SuperCrypt::$KEYMAX);
            $vector->add_1((new \org\allbinary\logic\control\crypt\SuperCrypt())->jinit_SuperCrypt_1($random)->encrypt_1($paymentInterface->getNumber_0()));
            $vector->add_1(\JN::toString_0(\JR::box('Integer', $random)));
            $calendar = \java\util\Calendar::getInstance_0();
            $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
            $vector->add_1($time);
            parent::insert_1($vector);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'add');
            }
        } catch (\Throwable $jxN78645) {
            $jcN78645 = \JR::caught($jxN78645);
            if (($jcN78645 instanceof \java\lang\Exception)) {
                $e = $jcN78645;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'add', $e);
            }
            } else {
                throw $jxN78645;
            }
        }
    }
    public function createTableStatement_0() {
        $entryData = \org\allbinary\business\entry\EntryData::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE)->append_1($this->tableName)->append_1($this->sqlStrings->START)->append_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ID)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_AUTO_INCREMENT_NOT_NULL)->append_1(\org\allbinary\business\user\UserData::$USERNAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1($entryData->DEFAULT)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$NAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$TYPE)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$EXPIRATION)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$NUMBER)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1($entryData->ENCRYPTION)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($entryData->TIMECREATED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($this->sqlStrings->PRIMARY_KEY)->append_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$ID)->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function drop_0() {
        return parent::dropTable_0();
    }
    public function insert_1($values) {
        parent::insert_1($values);
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
}

\org\allbinary\data\tables\user\commerce\money\payment\PaymentEntity::jclinit();

