<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\sql;

class AbSqlTable extends \org\allbinary\logic\communication\sql\AbSqlBasic {
    public $logUtil = null;
    public $tableName = null;
    public $METHOD_CREATED_TABLE = null;
    public $METHOD_DROP_TABLE = null;
    public $TABLE_CREATION_SUCCESS = null;
    public $DROPPED_SUCCESS = null;
    public static $jci_AbSqlTable = false;

    public static function jclinit() {
        if (self::$jci_AbSqlTable) {
            return;
        }
        self::$jci_AbSqlTable = true;
    }

    public function initFields_AbSqlTable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->METHOD_CREATED_TABLE = 'createTable()';
        $this->METHOD_DROP_TABLE = 'dropTable()';
        $this->TABLE_CREATION_SUCCESS = 'Table Creation Successful: ';
        $this->DROPPED_SUCCESS = ' Dropped Successfully';
        return $this;
    }
    public function jinit_AbSqlTable_1($databaseConnectionInfoInterface) {
        $this->jinit_AbSqlBasic_1($databaseConnectionInfoInterface);
        $this->initFields_AbSqlTable();
        return $this;
    }
    public function setTableName_1($tableName) {
        $this->tableName = $tableName;
    }
    public function getTableName_0() {
        return $this->tableName;
    }
    public function createTable_1($data) {
        try {
            $this->executeSQLStatement_1($data);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3((((\JR::s($this->TABLE_CREATION_SUCCESS) . \JR::s($this->tableName)) . ' with statement: ') . \JR::s($data)), $this, $this->METHOD_CREATED_TABLE);
            }
            return (\JR::s($this->tableName) . \JR::s($this->sqlStrings->CREATE_RETURN));
        } catch (\Throwable $jxN70992) {
            $jcN70992 = \JR::caught($jxN70992);
            if (($jcN70992 instanceof \java\lang\Exception)) {
                $e = $jcN70992;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4(((('Table Creation Failed: ' . \JR::s($this->tableName)) . ' with statement: ') . \JR::s($data)), $this, $this->METHOD_CREATED_TABLE, $e);
            }
            return (('Failed to Create ' . \JR::s($this->tableName)) . ' table.');
            } else {
                throw $jxN70992;
            }
        }
    }
    public function dropTable_0() {
        $sqlStatement = (\JR::s($this->sqlStrings->DROP_TABLE) . \JR::s($this->tableName));
        try {
            $this->executeSQLStatement_1($sqlStatement);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3((\JR::str($this->SUCCESS_SQL_STATEMENT) . \JR::s($sqlStatement)), $this, $this->METHOD_DROP_TABLE);
            }
            return (\JR::s($this->tableName) . \JR::s($this->DROPPED_SUCCESS));
        } catch (\Throwable $jxN71552) {
            $jcN71552 = \JR::caught($jxN71552);
            if (($jcN71552 instanceof \java\lang\Exception)) {
                $e = $jcN71552;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4((\JR::str($this->FAILED_SQL_STATEMENT) . \JR::s($sqlStatement)), $this, $this->METHOD_DROP_TABLE, $e);
            }
            return (('Failed to Drop ' . \JR::s($this->tableName)) . ' table.');
            } else {
                throw $jxN71552;
            }
        }
    }
}

\org\allbinary\logic\communication\sql\AbSqlTable::jclinit();

