<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user;

class UserEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\user\UserEntityInterface {
    public $logUtil = null;
    public $tableName = null;
    public $COMMAND_SUCCESS_FOR_USER = null;
    public $PASSWORD_LABEL = null;
    public $EQUALS = null;
    public $COMMAND_SUCCESS_BUT_LOGIN_FAILED = null;
    public $INVALID_PASSWORD_LABEL = null;
    public $NOT_EQUAL = null;
    public $END_QUOTES = null;
    public static $jci_UserEntity = false;

    public static function jclinit() {
        if (self::$jci_UserEntity) {
            return;
        }
        self::$jci_UserEntity = true;
    }

    public function initFields_UserEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tableName = 'user';
        $this->COMMAND_SUCCESS_FOR_USER = 'Command Success for user: ';
        $this->PASSWORD_LABEL = ' Password: ';
        $this->EQUALS = '==';
        $this->COMMAND_SUCCESS_BUT_LOGIN_FAILED = 'Command Success but login failed for user: ';
        $this->INVALID_PASSWORD_LABEL = " Password: \n\"";
        $this->NOT_EQUAL = "\"!=\"";
        $this->END_QUOTES = \org\allbinary\string\CommonSeps::getInstance_0()->QUOTE;
        return $this;
    }
    public function jinit_UserEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_UserEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function insert_1($values) {
        try {
            parent::insert_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->INSERT);
            }
        } catch (\Throwable $jxN78432) {
            $jcN78432 = \JR::caught($jxN78432);
            if (($jcN78432 instanceof \java\lang\Exception)) {
                $e = $jcN78432;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->INSERT, $e);
            }
            } else {
                throw $jxN78432;
            }
        }
    }
    public function getAdministrators_0() {
        return $this->getUsersWithRole_1(\org\allbinary\business\user\role\UserRoleFactory::getInstance_0()->ADMINISTRATOR);
    }
    public function getStoreManagers_1($storeFrontInterface) {
        $keysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $usersVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $keysAndValues->put_2(\JS::toString_0(\org\allbinary\business\user\role\UserRoleData::$NAME), \JV::toString_0(\org\allbinary\business\user\role\UserRoleFactory::getInstance_0()->STOREMANAGER));
        $keysAndValues->put_2(\org\allbinary\business\user\UserData::$PERMISSIONS, $storeFrontInterface->getName_0());
        $usersHashMapVector = parent::getRows_1($keysAndValues);
        $size = $usersHashMapVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $userHashMap = $usersHashMapVector->get_1($i);
            if (($userHashMap !== null)) {
                $usersVector->add_1((new \org\allbinary\business\user\modules\User())->jinit_User_1($userHashMap));
            }
        }
        return $usersVector;
    }
    public function getCustomers_0() {
        return $this->getUsersWithRole_1(\org\allbinary\business\user\role\UserRoleFactory::getInstance_0()->CUSTOMER);
    }
    public function getUsersWithRole_1($userRole) {
        $keysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $usersVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $keysAndValues->put_2(\JS::toString_0(\org\allbinary\business\user\role\UserRoleData::$NAME), $userRole->toString_0());
        $usersHashMapVector = parent::getRows_1($keysAndValues);
        $size = $usersHashMapVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $userHashMap = $usersHashMapVector->get_1($index);
            if (($userHashMap !== null)) {
                $usersVector->add_1((new \org\allbinary\business\user\modules\User())->jinit_User_1($userHashMap));
            }
        }
        return $usersVector;
    }
    public function getUsers_1($storeFrontInterface) {
        $keysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $usersVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $keysAndValues->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $storeFrontInterface->getName_0());
        $usersHashMapVector = parent::getRows_1($keysAndValues);
        $size = $usersHashMapVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $userHashMap = $usersHashMapVector->get_1($index);
            if (($userHashMap !== null)) {
                $usersVector->add_1((new \org\allbinary\business\user\modules\User())->jinit_User_1($userHashMap));
            }
        }
        return $usersVector;
    }
    public function getUser_1($userName) {
        $row = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $row->put_2(\org\allbinary\business\user\UserData::$USERNAME, $userName);
        $userHashMap = parent::getRow_1($row);
        if (($userHashMap !== null)) {
            return \org\allbinary\business\user\CreateUserFactory::getInstance_1($userHashMap);
        } else {
            return null;
        }
    }
    public function deleteWhere_2($key, $value) {
        try {
            parent::deleteWhere_2($key, $value);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'deleteWhere');
            }
        } catch (\Throwable $jxN80887) {
            $jcN80887 = \JR::caught($jxN80887);
            if (($jcN80887 instanceof \java\lang\Exception)) {
                $e = $jcN80887;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'deleteWhere', $e);
            }
            } else {
                throw $jxN80887;
            }
        }
    }
    public function login_2($userName, $password) {
        try {
            $isUserNameAndPasswordCorrect = 0;
            $result = parent::getField_3(\org\allbinary\business\user\UserData::$USERNAME, $userName, \org\allbinary\business\user\UserData::$PASSWORD);
            $encryption = parent::getField_3(\org\allbinary\business\user\UserData::$USERNAME, $userName, \org\allbinary\business\entry\EntryData::getInstance_0()->ENCRYPTION);
            if ((($encryption !== null) && (\JS::compareTo_1($encryption, $this->stringUtil->EMPTY_STRING) != 0))) {
                $isUserNameAndPasswordCorrect = \JS::compareTo_1($result, (new \org\allbinary\logic\control\crypt\SuperCrypt())->jinit_SuperCrypt_1(\JN::intValue_0(\JR::box('Integer', $encryption)))->encrypt_1($password));
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3((('Command Success but login failed for user: ' . \JR::s($userName)) . ' because user did not exist'), $this, 'login');
                }
                return \org\allbinary\globals\GLOBALS2::$LOGINFAILED;
            }
            if (($isUserNameAndPasswordCorrect == 0)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1($this->COMMAND_SUCCESS_FOR_USER);
                    $stringBuffer->append_1($userName);
                    $stringBuffer->append_1($this->PASSWORD_LABEL);
                    $stringBuffer->append_1($password);
                    $stringBuffer->append_1($this->EQUALS);
                    $stringBuffer->append_1($result);
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'login');
                }
                return \org\allbinary\globals\GLOBALS2::$LOGINSUCCESS;
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1($this->COMMAND_SUCCESS_BUT_LOGIN_FAILED);
                    $stringBuffer->append_1($userName);
                    $stringBuffer->append_1($this->INVALID_PASSWORD_LABEL);
                    $stringBuffer->append_1((new \org\allbinary\logic\control\crypt\SuperCrypt())->jinit_SuperCrypt_1(\JN::intValue_0(\JR::box('Integer', $encryption)))->encrypt_1($password));
                    $stringBuffer->append_1($this->NOT_EQUAL);
                    $stringBuffer->append_1($result);
                    $stringBuffer->append_1($this->END_QUOTES);
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'login');
                }
                return \org\allbinary\globals\GLOBALS2::$LOGINFAILED;
            }
        } catch (\Throwable $jxN81262) {
            $jcN81262 = \JR::caught($jxN81262);
            if (($jcN81262 instanceof \java\lang\Exception)) {
                $e = $jcN81262;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'login', $e);
            }
            return 'Error';
            } else {
                throw $jxN81262;
            }
        }
    }
    public function update_2($userName, $updatedValues) {
        parent::updateWhere_3(\org\allbinary\business\user\UserData::$USERNAME, $userName, $updatedValues);
    }
    public function dropTables_0() {
        return parent::dropTable_0();
    }
    public function createTableStatement_0() {
        $entryData = \org\allbinary\business\entry\EntryData::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE)->append_1($this->tableName)->append_1($this->sqlStrings->START)->append_1(\org\allbinary\business\user\UserData::$USERNAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\UserData::$PREFIXNAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$FIRSTNAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$LASTNAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$MIDDLENAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$SUFFIXNAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$COMPANY)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$POSITIONATCOMPANY)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$MAINEMAIL)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\UserData::$SECONDARYEMAIL)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$HOMEPHONE)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$CELLPHONE)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$WORKPHONE)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$OTHERCONTACT)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$ELECTRONICDEVICE)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$FAX)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\JS::toString_0(\org\allbinary\business\user\role\UserRoleData::$NAME))->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\UserData::$CONFIGURATION)->append_1($this->sqlTypeStrings->BLOB_NOT_NULL)->append_1(\org\allbinary\business\user\UserData::$PERMISSIONS)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1($entryData->ENCRYPTION)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1(\org\allbinary\business\user\UserData::$SECRET)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1(\org\allbinary\business\user\UserData::$PASSWORD)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1($entryData->ENABLE)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1($entryData->TIMECREATED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($entryData->LASTMODIFIED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($this->sqlStrings->PRIMARY_KEY)->append_1(\org\allbinary\business\user\UserData::$USERNAME)->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
}

\org\allbinary\data\tables\user\UserEntity::jclinit();

