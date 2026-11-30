<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init;

class InitSql extends \java\lang\Object_ {
    public $stringUtil = null;
    public $commonSeps = null;
    public $sqlTypeStrings = null;
    public $sqlStrings = null;
    public $stdUtil = null;
    public $INSERT = null;
    public $UPDATE = null;
    public $databaseConnectionInfoInterface = null;
    public $userid = null;
    public $password = null;
    public $tableName = null;
    public $conn = null;
    public $useridAndPassword = false;
    public $SUCCESS_SQL_STATEMENT = null;
    public $FAILED_SQL_STATEMENT = null;
    public $INIT_SQL = null;
    public $commonStrings = null;
    public $EQUAL_QUOTE = null;
    public $METHOD_GET_ROW = null;
    public $METHOD_UPDATE_WHERE = null;
    public $ROW_VALUE_LABEL = null;
    public $NO_RESULTS_IN_RESULT_SET = null;
    public $INSERT_END = null;
    public static $jci_InitSql = false;

    public static function jclinit() {
        if (self::$jci_InitSql) {
            return;
        }
        self::$jci_InitSql = true;
    }

    public function initFields_InitSql() {
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->sqlTypeStrings = \org\allbinary\logic\communication\sql\SqlTypeStrings::getInstance_0();
        $this->sqlStrings = \org\allbinary\logic\communication\sql\SqlStrings::getInstance_0();
        $this->stdUtil = \org\allbinary\logic\StdUtil::getInstance_0();
        $this->INSERT = 'insert';
        $this->UPDATE = 'update';
        $this->SUCCESS_SQL_STATEMENT = "Success\nSQL Statement: ";
        $this->FAILED_SQL_STATEMENT = "Failed\nSQL Statement: ";
        $this->INIT_SQL = 'InitSql';
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->EQUAL_QUOTE = "=\"";
        $this->METHOD_GET_ROW = 'getRow()';
        $this->METHOD_UPDATE_WHERE = 'updateWhere()';
        $this->ROW_VALUE_LABEL = 'Row Value: ';
        $this->NO_RESULTS_IN_RESULT_SET = 'No Results in ResultSet';
        $this->INSERT_END = '\')';
        return $this;
    }
    public function jinit_InitSql_1($databaseConnectionInfoInterface) {
        $this->jinit_Object_0();
        $this->initFields_InitSql();
        $this->setDatabaseConnectionInfoInterface_1($databaseConnectionInfoInterface);
        return $this;
    }
    public function setTable_1($tableName) {
        $this->tableName = $tableName;
    }
    public function setDatabaseConnectionInfoInterface_1($databaseConnectionInfoInterface) {
        $this->databaseConnectionInfoInterface = $databaseConnectionInfoInterface;
    }
    public function createTable_1($tableData) {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Creating Table: ');
            $stringBuffer->append_1($tableData);
            \org\allbinary\logic\communication\log\PreLogUtil::put_3($stringBuffer->toString_0(), $this->INIT_SQL, 'createTable()');
            $this->executeSQLStatement_1($tableData);
            return true;
        } catch (\Throwable $jxN75525) {
            $jcN75525 = \JR::caught($jxN75525);
            if (($jcN75525 instanceof \java\lang\Exception)) {
                $e = $jcN75525;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this->INIT_SQL, 'createTable()', $e);
            }
            return false;
            } else {
                throw $jxN75525;
            }
        }
    }
    public function dropTable_0() {
        $sqlStatement = (\JR::s($this->sqlStrings->DROP_TABLE) . \JR::s($this->tableName));
        try {
            $this->executeSQLStatement_1($sqlStatement);
            return true;
        } catch (\Throwable $jxN75997) {
            $jcN75997 = \JR::caught($jxN75997);
            if (($jcN75997 instanceof \java\lang\Exception)) {
                $e = $jcN75997;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this->INIT_SQL, 'dropTables()', $e);
            }
            return false;
            } else {
                throw $jxN75997;
            }
        }
    }
    public function getRow_1($keysAndValues) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->SELECT_ALL_FROM);
        $stringBuffer->append_1($this->tableName);
        $stringBuffer->append_1($this->sqlStrings->WHERE);
        try {
            $result = null;
            $set = $keysAndValues->keySet_0();
            $keyArray = $set->toArray_0();
            $size = \count($keyArray);
            $i = 0;
            for (; ($i < $size); $i = \JR::i32($i + 1)) {
                $key = $keyArray[$i];
                $value = \JR::newString($keysAndValues->get_1($key));
                $stringBuffer->append_1($key);
                $stringBuffer->append_1($this->sqlStrings->EQUAL_QUOTE);
                $stringBuffer->append_1($this->getValue_1($value));
                $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
                if (($i < \JR::i32($size - 1))) {
                    $stringBuffer->append_1($this->sqlStrings->AND);
                }
            }
            $sqlStatement = $stringBuffer->toString_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3((\JR::s($this->sqlStrings->SQL_STATEMENT_LABEL) . \JR::s($sqlStatement)), $this->INIT_SQL, $this->METHOD_GET_ROW);
            }
            $rset = $this->executeSQLStatement_1($sqlStatement);
            $resultSetMetaData = $rset->getMetaData_0();
            while ($rset->next_0()) {
                $result = $this->stdUtil->createHashMap_0();
                $columnCount = $resultSetMetaData->getColumnCount_0();
                $index = 1;
                for (; ($index <= $columnCount); $index = \JR::i32($index + 1)) {
                    $columnName = $resultSetMetaData->getColumnName_1($index);
                    $field = $rset->getString_1($columnName);
                    $result->put_2($columnName, $field);
                }
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3((\JR::s($this->ROW_VALUE_LABEL) . \JR::s($result->toString_0())), $this->INIT_SQL, $this->METHOD_GET_ROW);
                }
                return $result;
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3($this->NO_RESULTS_IN_RESULT_SET, $this->INIT_SQL, $this->METHOD_GET_ROW);
            }
            return null;
        } catch (\Throwable $jxN76389) {
            $jcN76389 = \JR::caught($jxN76389);
            if (($jcN76389 instanceof \java\lang\Exception)) {
                $e = $jcN76389;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4((\JR::s($this->FAILED_SQL_STATEMENT) . \JR::str($stringBuffer)), $this->INIT_SQL, $this->METHOD_GET_ROW, $e);
            }
            return null;
            } else {
                throw $jxN76389;
            }
        }
    }
    public function updateWhere_3($key, $value, $updatedKeyValuePairs) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->UPDATE);
        $stringBuffer->append_1($this->tableName);
        $stringBuffer->append_1($this->sqlStrings->SET);
        try {
            $columnArray = $updatedKeyValuePairs->keySet_0()->toArray_0();
            $size = \count($columnArray);
            $i = 0;
            for (; ($i < $size); $i = \JR::i32($i + 1)) {
                $columnName = \JV::toString_0($columnArray[$i]);
                $stringBuffer->append_1($this->commonSeps->SPACE);
                $stringBuffer->append_1($columnName);
                $stringBuffer->append_1($this->EQUAL_QUOTE);
                $columnValue = $updatedKeyValuePairs->get_1($columnName);
                if (($columnValue === null)) {
                    $columnValue = $this->stringUtil->EMPTY_STRING;
                } else {
                }
                $stringBuffer->append_1($this->getValue_1($columnValue));
                $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
                if (($i < \JR::i32($size - 1))) {
                    $stringBuffer->append_1($this->commonSeps->COMMA);
                }
            }
            $stringBuffer->append_1($this->sqlStrings->WHERE);
            $stringBuffer->append_1($key);
            $stringBuffer->append_1($this->sqlStrings->EQUAL_QUOTE);
            $stringBuffer->append_1($this->getValue_1($value));
            $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
            $sqlStatement = $stringBuffer->toString_0();
            $this->executeSQLStatement_1($sqlStatement);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3((\JR::s($this->SUCCESS_SQL_STATEMENT) . \JR::s($sqlStatement)), $this->INIT_SQL, $this->METHOD_UPDATE_WHERE);
            }
        } catch (\Throwable $jxN78276) {
            $jcN78276 = \JR::caught($jxN78276);
            if (($jcN78276 instanceof \java\lang\Exception)) {
                $e = $jcN78276;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4((\JR::s($this->FAILED_SQL_STATEMENT) . \JR::str($stringBuffer)), $this->INIT_SQL, $this->METHOD_UPDATE_WHERE, $e);
            }
            } else {
                throw $jxN78276;
            }
        }
    }
    public function insert_1($values) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->INSERT_INTO);
        $stringBuffer->append_1($this->tableName);
        $stringBuffer->append_1($this->sqlStrings->VALUES);
        try {
            $size = $values->size_0();
            $i = 0;
            for (; ($i < \JR::i32($size - 1)); $i = \JR::i32($i + 1)) {
                $value = $this->getValue_1($values->get_1($i));
                $stringBuffer->append_1($value);
                $stringBuffer->append_1($this->sqlStrings->SINGLE_QUOTE_COMMA_SEP);
            }
            $value = $this->getValue_1($values->get_1(\JR::i32($values->size_0() - 1)));
            $stringBuffer->append_1($value);
            $stringBuffer->append_1($this->INSERT_END);
            $sqlStatement = $stringBuffer->toString_0();
            $this->executeSQLStatement_1($sqlStatement);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3((\JR::s($this->SUCCESS_SQL_STATEMENT) . \JR::s($sqlStatement)), $this->INIT_SQL, $this->INSERT);
            }
        } catch (\Throwable $jxN79734) {
            $jcN79734 = \JR::caught($jxN79734);
            if (($jcN79734 instanceof \java\lang\Exception)) {
                $e = $jcN79734;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4((\JR::s($this->FAILED_SQL_STATEMENT) . \JR::s($stringBuffer->toString_0())), $this->INIT_SQL, $this->INSERT, $e);
            }
            } else {
                throw $jxN79734;
            }
        }
    }
    public function getValue_1($value) {
        if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($value)) {
            return $this->stringUtil->EMPTY_STRING;
        } else {
            return $value;
        }
    }
    public function executeSQLStatement_1($statement) {
        try {
            if (($this->conn === null)) {
                $this->initialize_0();
            }
            $stmt = $this->conn->createStatement_0();
            $stmt->execute_1($statement);
            $rset = $stmt->getResultSet_0();
            $stmt->close_0();
            return $rset;
        } catch (\Throwable $jxN80772) {
            $jcN80772 = \JR::caught($jxN80772);
            if (($jcN80772 instanceof \java\sql\SQLException)) {
                $e = $jcN80772;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this->INIT_SQL, 'executeSQLStatement()', $e);
            }
            throw \JR::t($e);
            } else if (($jcN80772 instanceof \java\lang\Exception)) {
                $e = $jcN80772;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this->INIT_SQL, 'executeSQLStatement()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN80772;
            }
        }
    }
    public function createConnection_0() {
        try {
            if (($this->useridAndPassword == true)) {
                $this->conn = \java\sql\DriverManager::getConnection_3($this->databaseConnectionInfoInterface->getUrl_0(), $this->userid, $this->password);
            } else {
                $this->conn = \java\sql\DriverManager::getConnection_1($this->databaseConnectionInfoInterface->getUrl_0());
            }
        } catch (\Throwable $jxN81385) {
            $jcN81385 = \JR::caught($jxN81385);
            if (($jcN81385 instanceof \java\sql\SQLException)) {
                $se = $jcN81385;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this->INIT_SQL, 'createConnection()', $se);
            throw \JR::t($se);
            } else {
                throw $jxN81385;
            }
        }
    }
    public function initialize_0() {
        try {
            try {
                $jdbcDriver = $this->databaseConnectionInfoInterface->getJdbcDriver_0();
                \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Loading DbConnnectionInfo: ')->append_1(\JR::getClass($this->databaseConnectionInfoInterface)->getName_0())->append_1(' Driver: ')->append_1($jdbcDriver)->toString_0(), $this->INIT_SQL, 'initialize()');
                \java\lang\Class_::forName_1($jdbcDriver)->newInstance_0();
            } catch (\Throwable $jxN81722) {
                $jcN81722 = \JR::caught($jxN81722);
                if (($jcN81722 instanceof \java\lang\Exception)) {
                    $e = $jcN81722;
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                    \org\allbinary\logic\communication\log\PreLogUtil::putOE_4(('LoadDriver Failed: ' . \JR::s($this->databaseConnectionInfoInterface->getJdbcDriver_0())), $this->INIT_SQL, 'initialize()', $e);
                }
                throw \JR::t($e);
                } else {
                    throw $jxN81722;
                }
            }
            if ((($this->userid === null) && ($this->password === null))) {
                $this->useridAndPassword = true;
            }
            $this->createConnection_0();
        } catch (\Throwable $jxN81714) {
            $jcN81714 = \JR::caught($jxN81714);
            if (($jcN81714 instanceof \java\lang\Exception)) {
                $se = $jcN81714;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this->INIT_SQL, 'initialize()', $se);
            }
            throw \JR::t($se);
            } else {
                throw $jxN81714;
            }
        }
    }
    public function getDatabaseConnectionInfoInterface_0() {
        return $this->databaseConnectionInfoInterface;
    }
}

\org\allbinary\business\init\InitSql::jclinit();

