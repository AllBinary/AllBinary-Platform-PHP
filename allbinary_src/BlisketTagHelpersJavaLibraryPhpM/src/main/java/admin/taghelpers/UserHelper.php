<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class UserHelper extends \admin\taghelpers\Table {
    public $logUtil = null;
    public $hashMap = null;
    public $pageContext = null;
    public $request = null;
    public $path = null;
    public $portion = null;
    public static $jci_UserHelper = false;

    public static function jclinit() {
        if (self::$jci_UserHelper) {
            return;
        }
        self::$jci_UserHelper = true;
    }

    public function initFields_UserHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_UserHelper_2($hashMap, $pageContext) {
        $this->jinit_Table_0();
        $this->initFields_UserHelper();
        $this->hashMap = $hashMap;
        $this->pageContext = $pageContext;
        $this->request = $pageContext->getRequest_0();
        $this->path = (\JR::s(\org\allbinary\globals\URLGLOBALS::getMainPath_0()) . \JR::s(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH));
        $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        return $this;
    }
    public function delete_0() {
        try {
            $requestHashMap = (new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($this->request)->toHashMap_0();
            $userName = (new \org\allbinary\business\user\username\UserName())->jinit_UserName_1($requestHashMap);
            \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->deleteWhere_2(\org\allbinary\business\user\UserData::$USERNAME, $userName->get_0());
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Successfully Removed the user with ');
            $stringBuffer->append_1(\org\allbinary\business\user\UserData::$USERNAME);
            $stringBuffer->append_1('=');
            $stringBuffer->append_1($userName->get_0());
            $stringBuffer->append_1(' from to the user table');
            $success = $stringBuffer->toString_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'delete()');
            }
            return $success;
        } catch (\Throwable $jxN88982) {
            $jcN88982 = \JR::caught($jxN88982);
            if (($jcN88982 instanceof \java\lang\Exception)) {
                $e = $jcN88982;
            $error = (('Failed to remove user with ' . \JR::s(\org\allbinary\business\user\UserData::$USERNAME)) . ' from User table');
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
            }
            return $error;
            } else {
                throw $jxN88982;
            }
        }
    }
    public function insert_0() {
        try {
            $userInterface = \org\allbinary\business\user\NewUserFactory::getInstance_2($this->request, $this->hashMap);
            $enable = $this->hashMap->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE);
            if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($enable))) {
                $userInterface->setEnable_1($enable);
            }
            $values = $userInterface->toVector_0();
            \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->insert_1($values);
            $success = 'New User Successfully added to the Users Table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'add()');
            }
            return $success;
        } catch (\Throwable $jxN89780) {
            $jcN89780 = \JR::caught($jxN89780);
            if (($jcN89780 instanceof \java\lang\Exception)) {
                $e = $jcN89780;
            $error = 'Failed to add User';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'add()', $e);
            }
            return $error;
            } else {
                throw $jxN89780;
            }
        }
    }
    public function update_0() {
        try {
            $user = \org\allbinary\business\user\NewUserFactory::getInstance_2($this->request, $this->hashMap);
            $values = $user->toHashMap_0();
            \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->update_2($user->getUserName_0(), $values);
            $success = 'New User Successfully added to the Users Table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'update()');
            }
            return $success;
        } catch (\Throwable $jxN90493) {
            $jcN90493 = \JR::caught($jxN90493);
            if (($jcN90493 instanceof \java\lang\Exception)) {
                $e = $jcN90493;
            $error = 'Failed to add User';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN90493;
            }
        }
    }
    public function drop_0() {
        try {
            $success = \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->dropTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
                $this->logUtil->putF_3($success, $this, $this->commonStrings->DROP);
            }
            return $success;
        } catch (\Throwable $jxN91040) {
            $jcN91040 = \JR::caught($jxN91040);
            if (($jcN91040 instanceof \java\lang\Exception)) {
                $e = $jcN91040;
            $error = 'Failed to drop user table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN91040;
            }
        }
    }
    public function create_0() {
        try {
            $success = \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->createTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
                $this->logUtil->putF_3($success, $this, 'create()');
            }
            return $success;
        } catch (\Throwable $jxN91474) {
            $jcN91474 = \JR::caught($jxN91474);
            if (($jcN91474 instanceof \java\lang\Exception)) {
                $e = $jcN91474;
            $error = 'Failed to create user table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN91474;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2(\org\allbinary\data\tables\user\UserEntityFactory::getInstance_0(), $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN91878) {
            $jcN91878 = \JR::caught($jxN91878);
            if (($jcN91878 instanceof \java\lang\Exception)) {
                $e = $jcN91878;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN91878;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1(\org\allbinary\data\tables\user\UserEntityFactory::getInstance_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN92357) {
            $jcN92357 = \JR::caught($jxN92357);
            if (($jcN92357 instanceof \java\lang\Exception)) {
                $e = $jcN92357;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN92357;
            }
        }
    }
}

\admin\taghelpers\UserHelper::jclinit();

