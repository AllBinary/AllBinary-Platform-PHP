<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\address;

class StreetAddressesEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\user\address\StreetAddressesEntityInterface {
    public $logUtil = null;
    public $userName = null;
    public static $jci_StreetAddressesEntity = false;

    public static function jclinit() {
        if (self::$jci_StreetAddressesEntity) {
            return;
        }
        self::$jci_StreetAddressesEntity = true;
    }

    public function initFields_StreetAddressesEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StreetAddressesEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_StreetAddressesEntity();
        return $this;
    }
    public function jinit_StreetAddressesEntity_1($userName) {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_StreetAddressesEntity();
        $this->userName = $userName;
        return $this;
    }
    public function remove_1($index) {
        try {
            $whereHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $whereHashMap->put_2(\org\allbinary\business\user\UserData::$USERNAME, $this->userName);
            $whereHashMap->put_2(\org\allbinary\business\user\address\StreetAddressData::$ID, \JN::toString_0($index));
            parent::deleteWhere_1($whereHashMap);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'remove');
            }
        } catch (\Throwable $jxN74326) {
            $jcN74326 = \JR::caught($jxN74326);
            if (($jcN74326 instanceof \java\lang\Exception)) {
                $e = $jcN74326;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'remove', $e);
            }
            } else {
                throw $jxN74326;
            }
        }
    }
    public function add_1($address) {
        $this->add_2($address, \org\allbinary\data\tables\TableDataFactory::getInstance_0()->INTEGER_MAX_VALUE_STRING);
    }
    public function add_2($address, $index) {
        try {
            $values = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $values->add_1($index);
            $values->add_1($this->userName);
            $values->add_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $values->add_1($address->getName_0());
            $values->add_1($address->getStreet_0());
            $values->add_1($address->getCity_0());
            $values->add_1($address->getState_0());
            $values->add_1($address->getCode_0());
            $values->add_1($address->getCountry_0());
            $calendar = \java\util\Calendar::getInstance_0();
            $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
            $values->add_1($time);
            parent::insert_1($values);
            $this->setDefault_1($this->getLastId_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'add');
            }
        } catch (\Throwable $jxN74940) {
            $jcN74940 = \JR::caught($jxN74940);
            if (($jcN74940 instanceof \java\lang\Exception)) {
                $e = $jcN74940;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'add', $e);
            }
            } else {
                throw $jxN74940;
            }
        }
    }
    public function update_1($address) {
        try {
            $addressHashMap = $address->toHashMap_0();
            $whereKeyValuePairs = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $whereKeyValuePairs->put_2(\org\allbinary\business\user\address\StreetAddressData::$ID, $address->getId_0());
            $whereKeyValuePairs->put_2(\org\allbinary\business\user\UserData::$USERNAME, $this->userName);
            parent::updateWhere_2($whereKeyValuePairs, $addressHashMap);
            $this->setDefault_1($address->getId_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'update');
            }
        } catch (\Throwable $jxN75873) {
            $jcN75873 = \JR::caught($jxN75873);
            if (($jcN75873 instanceof \java\lang\Exception)) {
                $e = $jcN75873;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'add', $e);
            }
            } else {
                throw $jxN75873;
            }
        }
    }
    public function getLastId_0() {
        return parent::getLargestIntegerInColumnWhere_3(\org\allbinary\business\user\address\StreetAddressData::$ID, \org\allbinary\business\user\UserData::$USERNAME, $this->userName);
    }
    public function get_0() {
        try {
            $streetAddressVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $keyAndValue = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $keyAndValue->put_2(\org\allbinary\business\user\UserData::$USERNAME, $this->userName);
            $addressList = parent::getRows_1($keyAndValue);
            $size = $addressList->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $addressHashMap = $addressList->get_1($index);
                $streetAddress = (new \org\allbinary\business\user\address\StreetAddress())->jinit_StreetAddress_1($addressHashMap);
                if (($streetAddress !== null)) {
                    $streetAddressVector->add_1($streetAddress);
                }
            }
            return $streetAddressVector;
        } catch (\Throwable $jxN76557) {
            $jcN76557 = \JR::caught($jxN76557);
            if (($jcN76557 instanceof \java\lang\Exception)) {
                $e = $jcN76557;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->GET, $e);
            }
            return null;
            } else {
                throw $jxN76557;
            }
        }
    }
    public function get_1($index) {
        try {
            $keyAndValue = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $keyAndValue->put_2(\org\allbinary\business\user\UserData::$USERNAME, $this->userName);
            $keyAndValue->put_2(\org\allbinary\business\user\address\StreetAddressData::$ID, \JN::toString_0($index));
            $addressHashMap = parent::getRow_1($keyAndValue);
            if (($addressHashMap !== null)) {
                return (new \org\allbinary\business\user\address\StreetAddress())->jinit_StreetAddress_1($addressHashMap);
            } else {
                return null;
            }
        } catch (\Throwable $jxN77273) {
            $jcN77273 = \JR::caught($jxN77273);
            if (($jcN77273 instanceof \java\lang\Exception)) {
                $e = $jcN77273;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->GET, $e);
            }
            return null;
            } else {
                throw $jxN77273;
            }
        }
    }
    public function getDefault_0() {
        try {
            $addressHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $updateKeyAndValue = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $updateKeyAndValue->put_2(\org\allbinary\business\user\address\StreetAddressData::$DEFAULT, \org\allbinary\business\user\address\StreetAddressData::$DEFAULT);
            $updateKeyAndValue->put_2(\org\allbinary\business\user\UserData::$USERNAME, $this->userName);
            $addressHashMap = parent::getRow_1($updateKeyAndValue);
            if (($addressHashMap !== null)) {
                $streetAddress = (new \org\allbinary\business\user\address\StreetAddress())->jinit_StreetAddress_1($addressHashMap);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'getDefault');
                }
                return $streetAddress;
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3('No Default Address Found', $this, 'getDefault');
                }
                return null;
            }
        } catch (\Throwable $jxN77787) {
            $jcN77787 = \JR::caught($jxN77787);
            if (($jcN77787 instanceof \java\lang\Exception)) {
                $e = $jcN77787;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'getDefault', $e);
            }
            return null;
            } else {
                throw $jxN77787;
            }
        }
    }
    public function setDefault_1($value) {
        try {
            $updateKeyAndValue = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $whereKeyAndValue = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $whereKeyAndValue->put_2(\org\allbinary\business\user\UserData::$USERNAME, $this->userName);
            $streetAddress = $this->getDefault_0();
            if (($streetAddress !== null)) {
                $updateKeyAndValue->put_2(\org\allbinary\business\user\address\StreetAddressData::$DEFAULT, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
                $whereKeyAndValue->put_2(\org\allbinary\business\user\address\StreetAddressData::$ID, $streetAddress->getId_0());
                parent::updateWhere_2($whereKeyAndValue, $updateKeyAndValue);
            }
            $whereKeyAndValue->put_2(\org\allbinary\business\user\address\StreetAddressData::$ID, $value);
            $updateKeyAndValue->put_2(\org\allbinary\business\user\address\StreetAddressData::$DEFAULT, \org\allbinary\business\user\address\StreetAddressData::$DEFAULT);
            parent::updateWhere_2($whereKeyAndValue, $updateKeyAndValue);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'setDefault');
            }
        } catch (\Throwable $jxN78551) {
            $jcN78551 = \JR::caught($jxN78551);
            if (($jcN78551 instanceof \java\lang\Exception)) {
                $e = $jcN78551;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'setShippingAddress', $e);
            }
            } else {
                throw $jxN78551;
            }
        }
    }
    public function getUserName_0() {
        return $this->userName;
    }
    public function createTableStatement_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE)->append_1($this->getTableName_0())->append_1($this->sqlStrings->START)->append_1(\org\allbinary\business\user\address\StreetAddressData::$ID)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_AUTO_INCREMENT_NOT_NULL)->append_1(\org\allbinary\business\user\UserData::$USERNAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\address\StreetAddressData::$DEFAULT)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\address\StreetAddressData::$NAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\address\StreetAddressData::$STREET)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\address\StreetAddressData::$CITY)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\address\StreetAddressData::$STATE)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\address\StreetAddressData::$CODE)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\address\StreetAddressData::$COUNTRY)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($this->sqlStrings->PRIMARY_KEY)->append_1(\org\allbinary\business\user\address\StreetAddressData::$ID)->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function drop_0() {
        return parent::dropTable_0();
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
}

\org\allbinary\data\tables\user\address\StreetAddressesEntity::jclinit();

