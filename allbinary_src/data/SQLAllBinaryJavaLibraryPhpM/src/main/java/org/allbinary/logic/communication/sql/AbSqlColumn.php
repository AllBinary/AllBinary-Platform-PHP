<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\sql;

class AbSqlColumn extends \org\allbinary\logic\communication\sql\AbSqlTable {
    public $logUtil = null;
    public $LARGEST_INT_VALUE_IN_COLUMN = null;
    public $METHOD_GET_LARGETS_INTEGER_IN_COLUMN = null;
    public $METHOD_GET_COLUMN = null;
    public $METHOD_GET_COLUMN_WHERE = null;
    public $INVALID_RESULT = null;
    public static $jci_AbSqlColumn = false;

    public static function jclinit() {
        if (self::$jci_AbSqlColumn) {
            return;
        }
        self::$jci_AbSqlColumn = true;
    }

    public function initFields_AbSqlColumn() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->LARGEST_INT_VALUE_IN_COLUMN = "\nLargest Int Value in column: ";
        $this->METHOD_GET_LARGETS_INTEGER_IN_COLUMN = 'getLargestIntegerInColumn';
        $this->METHOD_GET_COLUMN = 'getColumn';
        $this->METHOD_GET_COLUMN_WHERE = 'getColumnWhere';
        $this->INVALID_RESULT = '-1';
        return $this;
    }
    public function jinit_AbSqlColumn_1($databaseConnectionInfoInterface) {
        $this->jinit_AbSqlTable_1($databaseConnectionInfoInterface);
        $this->initFields_AbSqlColumn();
        return $this;
    }
    public function getLargestIntegerInColumnWhere_3($columnName, $key, $value) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->SELECT);
        $stringBuffer->append_1($columnName);
        $stringBuffer->append_1($this->sqlStrings->FROM);
        $stringBuffer->append_1($this->getTableName_0());
        $stringBuffer->append_1($this->sqlStrings->WHERE);
        $stringBuffer->append_1($key);
        $stringBuffer->append_1($this->sqlStrings->EQUAL_QUOTE);
        $stringBuffer->append_1($value);
        $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
        $sqlStatement = $stringBuffer->toString_0();
        try {
            $largest = 0;
            $rset = $this->executeSQLStatement_1($sqlStatement);
            while ($rset->next_0()) {
                $intValue = $rset->getInt_1($columnName);
                if (($intValue > $largest)) {
                    $largest = $intValue;
                }
            }
            $largestAsString = \JN::toString_0(\JR::box('Integer', $largest));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1($this->sqlStrings->SQL_STATEMENT_LABEL);
                $stringBuffer->append_1($sqlStatement);
                $stringBuffer->append_1($this->LARGEST_INT_VALUE_IN_COLUMN);
                $stringBuffer->append_1($largestAsString);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->METHOD_GET_LARGETS_INTEGER_IN_COLUMN);
            }
            return $largestAsString;
        } catch (\Throwable $jxN71783) {
            $jcN71783 = \JR::caught($jxN71783);
            if (($jcN71783 instanceof \java\lang\Exception)) {
                $e = $jcN71783;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4((\JR::str($this->FAILED_SQL_STATEMENT) . \JR::s($sqlStatement)), $this, $this->METHOD_GET_LARGETS_INTEGER_IN_COLUMN, $e);
            }
            return $this->INVALID_RESULT;
            } else {
                throw $jxN71783;
            }
        }
    }
    public function getColumn_1($columnName) {
        $column = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->SELECT);
        $stringBuffer->append_1($columnName);
        $stringBuffer->append_1($this->sqlStrings->FROM);
        $stringBuffer->append_1($this->getTableName_0());
        $sqlStatement = $stringBuffer->toString_0();
        try {
            $rset = $this->executeSQLStatement_1($sqlStatement);
            while ($rset->next_0()) {
                $field = \JV::toString_0($rset->getObject_1($columnName));
                $column->add_1($field);
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1($this->sqlStrings->SQL_STATEMENT_LABEL);
                $stringBuffer->append_1($sqlStatement);
                $stringBuffer->append_1($this->sqlStrings->COLUMN_VALUE);
                $stringBuffer->append_1($column->toString_0());
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->METHOD_GET_COLUMN);
            }
            return $column;
        } catch (\Throwable $jxN72951) {
            $jcN72951 = \JR::caught($jxN72951);
            if (($jcN72951 instanceof \java\lang\Exception)) {
                $e = $jcN72951;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4((\JR::str($this->FAILED_SQL_STATEMENT) . \JR::s($sqlStatement)), $this, $this->METHOD_GET_COLUMN, $e);
            }
            return $column;
            } else {
                throw $jxN72951;
            }
        }
    }
    public function getColumnWhere_3($columnName, $key, $value) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->SELECT);
        $stringBuffer->append_1($columnName);
        $stringBuffer->append_1($this->sqlStrings->FROM);
        $stringBuffer->append_1($this->getTableName_0());
        $stringBuffer->append_1($this->sqlStrings->WHERE);
        $stringBuffer->append_1($key);
        $stringBuffer->append_1($this->sqlStrings->EQUAL_QUOTE);
        $stringBuffer->append_1($value);
        $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
        $sqlStatement = $stringBuffer->toString_0();
        $column = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $rset = null;
        $field = null;
        try {
            $rset = $this->executeSQLStatement_1($sqlStatement);
            while ($rset->next_0()) {
                $field = \JV::toString_0($rset->getObject_1($columnName));
                $column->add_1($field);
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1($this->sqlStrings->SQL_STATEMENT_LABEL);
                $stringBuffer->append_1($sqlStatement);
                $stringBuffer->append_1($this->sqlStrings->COLUMN_VALUE);
                $stringBuffer->append_1($column->toString_0());
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->METHOD_GET_COLUMN_WHERE);
            }
            return $column;
        } catch (\Throwable $jxN74220) {
            $jcN74220 = \JR::caught($jxN74220);
            if (($jcN74220 instanceof \java\lang\Exception)) {
                $e = $jcN74220;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4((\JR::str($this->FAILED_SQL_STATEMENT) . \JR::s($sqlStatement)), $this, $this->METHOD_GET_COLUMN_WHERE, $e);
            }
            return $column;
            } else {
                throw $jxN74220;
            }
        }
    }
}

\org\allbinary\logic\communication\sql\AbSqlColumn::jclinit();

