<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\sql;

class AbDatabaseManagement extends \org\allbinary\logic\communication\sql\AbSqlBean {
    public $logUtil = null;
    public $commonStrings = null;
    public $sqlCommandLog = null;
    public $GRANT_ALL = null;
    public $DOT_STAR = null;
    public $TO = null;
    public $AT_LOCALHOST = null;
    public $IDENTIFIED_BY = null;
    public $WITH_GRANT_OPTION = null;
    public $FAILED = null;
    public $GET_HOST_NAME = null;
    public $METHOD_ADD_USER = null;
    public $METHOD_ADD_USERS = null;
    public $METHOD_ADD_DB = null;
    public $METHOD_ADD_DATABASES = null;
    public $METHOD_ADD_TABLES = null;
    public $UNABLE_TO_CREATE_USER = null;
    public $UNABLE_TO_CREATE_DATABASE = null;
    public $UNABLE_TO_CREATE_TABLES = null;
    public $ADD_TABLES_RESULTS_LABEL = null;
    public static $jci_AbDatabaseManagement = false;

    public static function jclinit() {
        if (self::$jci_AbDatabaseManagement) {
            return;
        }
        self::$jci_AbDatabaseManagement = true;
    }

    public function initFields_AbDatabaseManagement() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->sqlCommandLog = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $this->GRANT_ALL = 'GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER ON ';
        $this->DOT_STAR = '.*';
        $this->TO = ' TO ';
        $this->AT_LOCALHOST = '@localhost';
        $this->IDENTIFIED_BY = ' IDENTIFIED BY \'';
        $this->WITH_GRANT_OPTION = '\' WITH GRANT OPTION';
        $this->FAILED = 'Failed';
        $this->GET_HOST_NAME = 'getHostName()';
        $this->METHOD_ADD_USER = 'addUser()';
        $this->METHOD_ADD_USERS = 'addUsers()';
        $this->METHOD_ADD_DB = 'addDb()';
        $this->METHOD_ADD_DATABASES = 'addDatabases()';
        $this->METHOD_ADD_TABLES = 'addTables()';
        $this->UNABLE_TO_CREATE_USER = 'Unable to Create User: ';
        $this->UNABLE_TO_CREATE_DATABASE = 'Unable to Create Database: ';
        $this->UNABLE_TO_CREATE_TABLES = 'Unable to Create Tables';
        $this->ADD_TABLES_RESULTS_LABEL = 'Add Table Results: ';
        return $this;
    }
    public function jinit_AbDatabaseManagement_1_DatabaseConnectionInfoInterface($databaseConnectionInfoInterface) {
        $this->jinit_AbSqlBean_1($databaseConnectionInfoInterface);
        $this->initFields_AbDatabaseManagement();
        return $this;
    }
    public function jinit_AbDatabaseManagement_1_DbConnectionInfo($connectionInfo) {
        $this->jinit_AbSqlBean_1($connectionInfo);
        $this->initFields_AbDatabaseManagement();
        return $this;
    }
    public function getHostName_0() {
        try {
            $addr = \java\net\InetAddress::getLocalHost_0();
            return $addr->getHostName_0();
        } catch (\Throwable $jxN71336) {
            $jcN71336 = \JR::caught($jxN71336);
            if (($jcN71336 instanceof \java\lang\Exception)) {
                $e = $jcN71336;
            $this->logUtil->put_4($this->FAILED, $this, $this->GET_HOST_NAME, $e);
            return null;
            } else {
                throw $jxN71336;
            }
        }
    }
    public function addDbUser_4($hostName, $db, $userName, $password) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->GRANT_ALL);
        $stringBuffer->append_1($db);
        $stringBuffer->append_1($this->DOT_STAR);
        $stringBuffer->append_1($this->TO);
        $stringBuffer->append_1($userName);
        $stringBuffer->append_1($hostName);
        $stringBuffer->append_1($this->IDENTIFIED_BY);
        $stringBuffer->append_1($password);
        $stringBuffer->append_1($this->WITH_GRANT_OPTION);
        $sqlStatement = $stringBuffer->toString_0();
        $this->sqlCommandLog->append_1($sqlStatement);
        $this->sqlCommandLog->append_1($this->commonSeps->NEW_LINE);
        parent::executeSQLStatement_1($sqlStatement);
        return true;
    }
    public function addDbUser_3($db, $userName, $password) {
        try {
            $this->addDbUser_4($this->AT_LOCALHOST, $db, $userName, $password);
            $hostName = $this->getHostName_0();
            if (($hostName !== null)) {
                $this->addDbUser_4($hostName, $db, $userName, $password);
            }
            return true;
        } catch (\Throwable $jxN72140) {
            $jcN72140 = \JR::caught($jxN72140);
            if (($jcN72140 instanceof \java\lang\Exception)) {
                $e = $jcN72140;
            $this->logUtil->put_4((\JR::s($this->UNABLE_TO_CREATE_USER) . \JR::s($userName)), $this, $this->METHOD_ADD_USER, $e);
            return false;
            } else {
                throw $jxN72140;
            }
        }
    }
    public function addDb_1($db) {
        try {
            $sqlStatement = (\JR::s($this->sqlStrings->CREATE_DATABASE) . \JR::s($db));
            $this->sqlCommandLog->append_1($sqlStatement);
            $this->sqlCommandLog->append_1($this->commonSeps->NEW_LINE);
            parent::executeSQLStatement_1($sqlStatement);
            return true;
        } catch (\Throwable $jxN72519) {
            $jcN72519 = \JR::caught($jxN72519);
            if (($jcN72519 instanceof \java\lang\Exception)) {
                $e = $jcN72519;
            $this->logUtil->put_4((\JR::s($this->UNABLE_TO_CREATE_DATABASE) . \JR::s($db)), $this, $this->METHOD_ADD_DB, $e);
            return false;
            } else {
                throw $jxN72519;
            }
        }
    }
    public function jinit_AbDatabaseManagement_1($a1) {
        if (\JR::isA($a1, 'DatabaseConnectionInfoInterface')) {
            return $this->jinit_AbDatabaseManagement_1_DatabaseConnectionInfoInterface($a1);
        }
        if (\JR::isA($a1, 'DbConnectionInfo')) {
            return $this->jinit_AbDatabaseManagement_1_DbConnectionInfo($a1);
        }
        return $this->jinit_AbDatabaseManagement_1_DatabaseConnectionInfoInterface($a1);
    }
}

\org\allbinary\logic\communication\sql\AbDatabaseManagement::jclinit();

