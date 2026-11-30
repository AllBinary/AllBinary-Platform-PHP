<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\sql;

class AbSqlBasic extends \java\lang\Object_ {
    public $logUtil = null;
    public $sqlConnectionPool = null;
    public $databaseConnectionInfoInterface = null;
    public $connectAttemptCounter = 0;
    public $conn = null;
    public $stringUtil = null;
    public $commonStrings = null;
    public $commonSeps = null;
    public $stdUtil = null;
    public $sqlTypeStrings = null;
    public $sqlStrings = null;
    public $INSERT = null;
    public $UPDATE = null;
    public $FAILED_SQL_STATEMENT = null;
    public $SUCCESS_SQL_STATEMENT = null;
    public $METHOD_EXECUTED_SQL_STATEMENT = null;
    public $METHOD_CREATE = null;
    public $DATABASE_CREATED_LABEL = null;
    public $DATABASE_CREATION_FAILED_LABEL = null;
    public $SQL_CONNECTION_FAILED = null;
    public $SQL_CONNECTION_RETRYING = null;
    public $SQL_CONNECTION_RETRY = null;
    public $METHOD_CREATE_CONNECTION = null;
    public $METHOD_INITIALIZE = null;
    public $LOAD_JDBC_DRIVER_FAILED_LABEL = null;
    public static $jci_AbSqlBasic = false;

    public static function jclinit() {
        if (self::$jci_AbSqlBasic) {
            return;
        }
        self::$jci_AbSqlBasic = true;
    }

    public function initFields_AbSqlBasic() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->sqlConnectionPool = \org\allbinary\logic\communication\sql\connection\pool\SqlConnectionPool::getInstance_0();
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->stdUtil = \org\allbinary\logic\StdUtil::getInstance_0();
        $this->sqlTypeStrings = \org\allbinary\logic\communication\sql\SqlTypeStrings::getInstance_0();
        $this->sqlStrings = \org\allbinary\logic\communication\sql\SqlStrings::getInstance_0();
        $this->INSERT = 'insert';
        $this->UPDATE = 'update';
        $this->FAILED_SQL_STATEMENT = "Failed\nSQL Statement: ";
        $this->SUCCESS_SQL_STATEMENT = "Success\nSQL Statement: ";
        $this->METHOD_EXECUTED_SQL_STATEMENT = 'executedSQLStatement';
        $this->METHOD_CREATE = 'create';
        $this->DATABASE_CREATED_LABEL = 'Database Created: ';
        $this->DATABASE_CREATION_FAILED_LABEL = 'Database Creation Failed: ';
        $this->SQL_CONNECTION_FAILED = 'SQL Connection Failed';
        $this->SQL_CONNECTION_RETRYING = 'SQL Connection Retrying';
        $this->SQL_CONNECTION_RETRY = 'SQL Connection Retry';
        $this->METHOD_CREATE_CONNECTION = 'createConnection()';
        $this->METHOD_INITIALIZE = 'initialize';
        $this->LOAD_JDBC_DRIVER_FAILED_LABEL = 'Load JDBC Driver Failed: ';
        return $this;
    }
    public function jinit_AbSqlBasic_1($databaseConnectionInfoInterface) {
        $this->jinit_Object_0();
        $this->initFields_AbSqlBasic();
        $this->databaseConnectionInfoInterface = $databaseConnectionInfoInterface;
        $this->connectAttemptCounter = 0;
        $this->conn = null;
        return $this;
    }
    public function executeSQLStatement_1($statement) {
        try {
            $this->initialize_0();
            $stmt = $this->conn->createStatement_0();
            $stmt->execute_1($statement);
            $rset = $stmt->getResultSet_0();
            $stmt->close_0();
            $tempConnection = $this->conn;
            $this->conn = null;
            $this->sqlConnectionPool->add_2($this->getDatabaseConnectionInfoInterface_0()->getUrl_0(), $tempConnection);
            return $rset;
        } catch (\Throwable $jxN76135) {
            $jcN76135 = \JR::caught($jxN76135);
            if (($jcN76135 instanceof \java\sql\SQLException)) {
                $e = $jcN76135;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4((\JR::s($this->FAILED_SQL_STATEMENT) . \JR::s($statement)), $this, $this->METHOD_EXECUTED_SQL_STATEMENT, $e);
            }
            $this->conn->close_0();
            $this->conn = null;
            throw \JR::t($e);
            } else {
                throw $jxN76135;
            }
        }
    }
    public function create_1($databaseName) {
        try {
            $this->executeSQLStatement_1((\JR::s($this->sqlStrings->CREATE_DATABASE) . \JR::s($databaseName)));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3((\JR::s($this->DATABASE_CREATED_LABEL) . \JR::s($databaseName)), $this, $this->METHOD_CREATE);
            }
            return (\JR::s($databaseName) . \JR::s($this->sqlStrings->CREATE_RETURN));
        } catch (\Throwable $jxN76732) {
            $jcN76732 = \JR::caught($jxN76732);
            if (($jcN76732 instanceof \java\lang\Exception)) {
                $e = $jcN76732;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4((\JR::s($this->DATABASE_CREATION_FAILED_LABEL) . \JR::s($databaseName)), $this, $this->METHOD_CREATE, $e);
            }
            return (\JR::s($this->DATABASE_CREATION_FAILED_LABEL) . \JR::s($databaseName));
            } else {
                throw $jxN76732;
            }
        }
    }
    public function createConnection_0() {
        try {
            $this->conn = $this->sqlConnectionPool->get_1($this->getDatabaseConnectionInfoInterface_0()->getUrl_0());
        } catch (\Throwable $jxN77206) {
            $jcN77206 = \JR::caught($jxN77206);
            if (($jcN77206 instanceof \java\sql\SQLException)) {
                $se = $jcN77206;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4($this->SQL_CONNECTION_RETRYING, $this, $this->METHOD_CREATE_CONNECTION, $se);
            }
            try {
                \java\lang\Thread::currentThread_0()->sleep_1(2000);
                if (($this->connectAttemptCounter < 10)) {
                    $this->connectAttemptCounter = \JR::i32($this->connectAttemptCounter + 1);
                    $this->initialize_0();
                }
            } catch (\Throwable $jxN77409) {
                $jcN77409 = \JR::caught($jxN77409);
                if (($jcN77409 instanceof \java\lang\Exception)) {
                    $e = $jcN77409;
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                    $this->logUtil->put_4((\JR::s($this->SQL_CONNECTION_RETRY) . \JR::s($se->getMessage_0())), $this, $this->METHOD_CREATE_CONNECTION, $e);
                }
                } else {
                    throw $jxN77409;
                }
            }
            } else {
                throw $jxN77206;
            }
        }
    }
    public function initialize_0() {
        try {
            {
                try {
                    $loader = \java\lang\Thread::currentThread_0()->getContextClassLoader_0();
                    $jdbcDriverClass = $loader->loadClass_1($this->getDatabaseConnectionInfoInterface_0()->getJdbcDriver_0());
                    $jdbcDriverClass->newInstance_0();
                } catch (\Throwable $jxN77767) {
                    $jcN77767 = \JR::caught($jxN77767);
                    if (($jcN77767 instanceof \java\lang\Exception)) {
                        $e = $jcN77767;
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                        $this->logUtil->put_4((\JR::s($this->LOAD_JDBC_DRIVER_FAILED_LABEL) . \JR::s($this->getDatabaseConnectionInfoInterface_0()->getJdbcDriver_0())), $this, $this->METHOD_INITIALIZE, $e);
                    }
                    } else {
                        throw $jxN77767;
                    }
                }
            }
            $this->createConnection_0();
        } catch (\Throwable $jxN77750) {
            $jcN77750 = \JR::caught($jxN77750);
            if (($jcN77750 instanceof \java\lang\Exception)) {
                $se = $jcN77750;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4($this->SQL_CONNECTION_FAILED, $this, $this->METHOD_INITIALIZE, $se);
            }
            } else {
                throw $jxN77750;
            }
        }
    }
    public function getDatabaseConnectionInfoInterface_0() {
        return $this->databaseConnectionInfoInterface;
    }
    public function setDatabaseConnectionInfoInterface_1($databaseConnectionInfoInterface) {
        $this->databaseConnectionInfoInterface = $databaseConnectionInfoInterface;
    }
}

\org\allbinary\logic\communication\sql\AbSqlBasic::jclinit();

