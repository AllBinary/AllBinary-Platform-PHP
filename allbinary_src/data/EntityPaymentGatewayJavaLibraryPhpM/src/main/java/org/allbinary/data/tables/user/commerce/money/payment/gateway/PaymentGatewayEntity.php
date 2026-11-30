<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\money\payment\gateway;

class PaymentGatewayEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntityInterface {
    public $logUtil = null;
    public $tableName = null;
    public static $jci_PaymentGatewayEntity = false;

    public static function jclinit() {
        if (self::$jci_PaymentGatewayEntity) {
            return;
        }
        self::$jci_PaymentGatewayEntity = true;
    }

    public function initFields_PaymentGatewayEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tableName = 'paymentgateways';
        return $this;
    }
    public function jinit_PaymentGatewayEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_PaymentGatewayEntity();
        $this->setTableName_1($this->tableName);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
            $this->logUtil->putF_3($this->commonStrings->CONSTRUCTOR, $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function add_1($paymentGatewayInterface) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, 'add');
            }
            $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $vector->add_1((new \org\allbinary\data\generator\PaymentGatewayIdGenerator())->jinit_PaymentGatewayIdGenerator_0()->getNext_0());
            $vector->addAllList_1((new \org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayEncryptedMapping())->jinit_PaymentGatewayEncryptedMapping_1($paymentGatewayInterface)->toVector_0());
            $calendar = \java\util\Calendar::getInstance_0();
            $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
            $vector->add_1($time);
            $vector->add_1($time);
            parent::insert_1($vector);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->END, $this, 'add');
            }
        } catch (\Throwable $jxN76182) {
            $jcN76182 = \JR::caught($jxN76182);
            if (($jcN76182 instanceof \java\lang\Exception)) {
                $e = $jcN76182;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'add', $e);
            }
            } else {
                throw $jxN76182;
            }
        }
    }
    public function update_1($paymentGatewayInterface) {
        try {
            $calendar = \java\util\Calendar::getInstance_0();
            $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
            $paymentGatewayInterface->setLastModified_1($time);
            $whereKeyValuePairs = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $whereKeyValuePairs->put_2(\JV::toString_0(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME), $paymentGatewayInterface->getStoreName_0());
            $whereKeyValuePairs->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME), $paymentGatewayInterface->getName_0());
            if (($whereKeyValuePairs->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED) !== null)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Don\'t update TimeCreated for update'));
            }
            $updateHashMap = (new \org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayEncryptedMapping())->jinit_PaymentGatewayEncryptedMapping_1($paymentGatewayInterface)->toHashMap_0();
            parent::updateWhere_2($whereKeyValuePairs, $updateHashMap);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'update');
            }
        } catch (\Throwable $jxN76972) {
            $jcN76972 = \JR::caught($jxN76972);
            if (($jcN76972 instanceof \java\lang\Exception)) {
                $e = $jcN76972;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'update', $e);
            }
            } else {
                throw $jxN76972;
            }
        }
    }
    public function getPaymentGatewayInterface_2($storeName, $paymentType) {
        try {
            $paymentGatewayHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $whereKeyAndValue = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $whereKeyAndValue->put_2(\JV::toString_0(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME), $storeName);
            $whereKeyAndValue->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME), $paymentType->getName_0());
            $paymentGatewayHashMap = parent::getRow_1($whereKeyAndValue);
            if (($paymentGatewayHashMap !== null)) {
                $userName = $paymentGatewayHashMap->get_1(\JS::toString_0(\org\allbinary\business\user\UserData::$USERNAME));
                $password = $paymentGatewayHashMap->get_1(\JS::toString_0(\org\allbinary\business\user\UserData::$PASSWORD));
                $special1 = $paymentGatewayHashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL1));
                $special2 = $paymentGatewayHashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL2));
                $special3 = $paymentGatewayHashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL3));
                $special4 = $paymentGatewayHashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL4));
                $special5 = $paymentGatewayHashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL5));
                $special6 = $paymentGatewayHashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL6));
                $special7 = $paymentGatewayHashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL7));
                $special8 = $paymentGatewayHashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL8));
                $special9 = $paymentGatewayHashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL9));
                $superCrypt = (new \org\allbinary\logic\control\crypt\SuperCrypt())->jinit_SuperCrypt_1(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$CRYPTNUM);
                $paymentGatewayHashMap->put_2(\JS::toString_0(\org\allbinary\business\user\UserData::$USERNAME), $superCrypt->decrypt_1($userName));
                $paymentGatewayHashMap->put_2(\JS::toString_0(\org\allbinary\business\user\UserData::$PASSWORD), $superCrypt->decrypt_1($password));
                $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL1), $superCrypt->decrypt_1($special1));
                $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL2), $superCrypt->decrypt_1($special2));
                $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL3), $superCrypt->decrypt_1($special3));
                $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL4), $superCrypt->decrypt_1($special4));
                $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL5), $superCrypt->decrypt_1($special5));
                $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL6), $superCrypt->decrypt_1($special6));
                $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL7), $superCrypt->decrypt_1($special7));
                $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL8), $superCrypt->decrypt_1($special8));
                $paymentGatewayHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL9), $superCrypt->decrypt_1($special9));
                $paymentGatewayInterface = (new \org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayInterfaceFactory())->jinit_PaymentGatewayInterfaceFactory_0()->getInstance_1($paymentGatewayHashMap);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'getPaymentGatewayInterface()');
                }
                return $paymentGatewayInterface;
            } else {
                return (new \org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayInterfaceFactory())->jinit_PaymentGatewayInterfaceFactory_0()->getInstance_1($paymentType);
            }
        } catch (\Throwable $jxN77813) {
            $jcN77813 = \JR::caught($jxN77813);
            if (($jcN77813 instanceof \java\lang\Exception)) {
                $e = $jcN77813;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4(('Command Failed for paymentType: ' . \JR::s($paymentType->getName_0())), $this, 'getPaymentGatewayInterface', $e);
            }
            return null;
            } else {
                throw $jxN77813;
            }
        }
    }
    public function findPaymentTypeVectorByStore_1($storeName) {
        try {
            $paymentGatewayNameVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $paymentGatewayNameVector = parent::getColumnWhere_3(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME), \JV::toString_0(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME), $storeName);
            if (($paymentGatewayNameVector !== null)) {
                $paymentGatewayVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
                $size = $paymentGatewayNameVector->size_0();
                $i = 0;
                for (; ($i < $size); $i = \JR::i32($i + 1)) {
                    $paymentTypeString = $paymentGatewayNameVector->get_1($i);
                    $paymentType = \org\allbinary\business\user\commerce\money\payment\types\BasicPaymentTypeUtil::getInstance_0()->get_1($paymentTypeString);
                    $paymentGatewayVector->add_1($paymentType);
                }
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'findPaymentTypeVectorByStore()');
                }
                return $paymentGatewayVector;
            } else {
                return (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            }
        } catch (\Throwable $jxN80352) {
            $jcN80352 = \JR::caught($jxN80352);
            if (($jcN80352 instanceof \java\lang\Exception)) {
                $e = $jcN80352;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'findPaymentTypeVectorByStore', $e);
            }
            return null;
            } else {
                throw $jxN80352;
            }
        }
    }
    public function remove_2($storeName, $paymentType) {
        try {
            $whereHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $whereHashMap->put_2(\JV::toString_0(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME), $storeName);
            $whereHashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME), $paymentType->getName_0());
            parent::deleteWhere_1($whereHashMap);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'remove');
            }
        } catch (\Throwable $jxN81199) {
            $jcN81199 = \JR::caught($jxN81199);
            if (($jcN81199 instanceof \java\lang\Exception)) {
                $e = $jcN81199;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'remove', $e);
            }
            } else {
                throw $jxN81199;
            }
        }
    }
    public function createTableStatement_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE);
        $stringBuffer->append_1($this->tableName);
        $stringBuffer->append_1($this->sqlStrings->START);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$ID));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_AUTO_INCREMENT_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$METHOD);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$MODE));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TESTPROTOCOL));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TESTSERVER));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TESTPORT));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TESTPATH));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SERVERPROTOCOL));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SERVER));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SERVERPORT));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SERVERPATH));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\UserData::$USERNAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\UserData::$PASSWORD);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$TIMEOUT));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYPROTOCOL));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYSERVER));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYPORT));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYPATH));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYUSERNAME));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYPASSWORD));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PROXYTIMEOUT));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL1));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL2));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL3));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL4));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL5));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL6));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL7));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL8));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$SPECIAL9));
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->sqlStrings->PRIMARY_KEY);
        $stringBuffer->append_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$ID));
        $stringBuffer->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
}

\org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntity::jclinit();

