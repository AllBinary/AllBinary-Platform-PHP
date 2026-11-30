<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\sql;

class AbSqlRow extends \org\allbinary\logic\communication\sql\AbSqlColumn {
    public $logUtil = null;
    public $EQUAL_QUOTE = null;
    public $ESCAPE_QUOTES = null;
    public $GET_ROW = null;
    public $METHOD_GET_ROW = null;
    public $METHOD_GET_ROWS = null;
    public $METHOD_GET_ALL_ROWS = null;
    public $METHOD_UPDATE_WHERE = null;
    public $METHOD_GET_ROWS_WHERE_BETWEEN = null;
    public $METHOD_DELETE_WHERE = null;
    public $ROW_VALUE_LABEL = null;
    public $ROW_VALUES_LABEL = null;
    public $NO_RESULTS_IN_RESULT_SET = null;
    public $COLUMN_NAME_LABEL = null;
    public $INSERT_END = null;
    public static $jci_AbSqlRow = false;

    public static function jclinit() {
        if (self::$jci_AbSqlRow) {
            return;
        }
        self::$jci_AbSqlRow = true;
    }

    public function initFields_AbSqlRow() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->EQUAL_QUOTE = "=\"";
        $this->ESCAPE_QUOTES = "\\\"";
        $this->GET_ROW = 'Row Value: ';
        $this->METHOD_GET_ROW = 'getRow()';
        $this->METHOD_GET_ROWS = 'getRows()';
        $this->METHOD_GET_ALL_ROWS = 'getAllRows()';
        $this->METHOD_UPDATE_WHERE = 'updateWhere()';
        $this->METHOD_GET_ROWS_WHERE_BETWEEN = 'getRowsWhereBetween()';
        $this->METHOD_DELETE_WHERE = 'deleteWhere()';
        $this->ROW_VALUE_LABEL = 'Row Value: ';
        $this->ROW_VALUES_LABEL = 'Row Values: ';
        $this->NO_RESULTS_IN_RESULT_SET = 'No Results in ResultSet';
        $this->COLUMN_NAME_LABEL = 'columnName: ';
        $this->INSERT_END = '\')';
        return $this;
    }
    public function jinit_AbSqlRow_1($databaseConnectionInfoInterface) {
        $this->jinit_AbSqlColumn_1($databaseConnectionInfoInterface);
        $this->initFields_AbSqlRow();
        return $this;
    }
    public function getValue_1($value) {
        if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($value)) {
            return $this->stringUtil->EMPTY_STRING;
        } else {
            return $value;
        }
    }
    public function updateWhere_3($key, $value, $updatedKeyValuePairs) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->UPDATE);
        $stringBuffer->append_1($this->getTableName_0());
        $stringBuffer->append_1($this->sqlStrings->SET);
        try {
            $keyArray = $updatedKeyValuePairs->keySet_0()->toArray_0();
            $size = \count($keyArray);
            $i = 0;
            for (; ($i < $size); $i = \JR::i32($i + 1)) {
                $columnName = \JV::toString_0($keyArray[$i]);
                $stringBuffer->append_1($this->commonSeps->SPACE);
                $stringBuffer->append_1($columnName);
                $stringBuffer->append_1($this->EQUAL_QUOTE);
                $columnValue = $updatedKeyValuePairs->get_1($columnName);
                if (($columnValue === null)) {
                    $columnValue = $this->stringUtil->EMPTY_STRING;
                } else {
                    $columnValue = (new \org\allbinary\logic\string\regex\replace\Replace())->jinit_Replace_2($this->sqlStrings->CLOSE_QUOTE, $this->ESCAPE_QUOTES)->all_1($columnValue);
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
                $this->logUtil->putF_3((\JR::str($this->SUCCESS_SQL_STATEMENT) . \JR::s($sqlStatement)), $this, $this->METHOD_UPDATE_WHERE);
            }
        } catch (\Throwable $jxN72573) {
            $jcN72573 = \JR::caught($jxN72573);
            if (($jcN72573 instanceof \java\lang\Exception)) {
                $e = $jcN72573;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4(\JR::arith('PLUS', $this->FAILED_SQL_STATEMENT, $stringBuffer), $this, $this->METHOD_UPDATE_WHERE, $e);
            }
            } else {
                throw $jxN72573;
            }
        }
    }
    public function updateWhere_2($whereKeyValuePairs, $updatedKeyValuePairs) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->UPDATE);
        $stringBuffer->append_1($this->getTableName_0());
        $stringBuffer->append_1($this->sqlStrings->SET);
        try {
            $keyArray = $updatedKeyValuePairs->keySet_0()->toArray_0();
            $size = \count($keyArray);
            $i = 0;
            for (; ($i < $size); $i = \JR::i32($i + 1)) {
                $columnName = \JV::toString_0($keyArray[$i]);
                $stringBuffer->append_1($this->commonSeps->SPACE);
                $stringBuffer->append_1($columnName);
                $stringBuffer->append_1($this->EQUAL_QUOTE);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3((\JR::s($this->COLUMN_NAME_LABEL) . \JR::s($columnName)), $this, $this->METHOD_UPDATE_WHERE);
                }
                $columnValue = $updatedKeyValuePairs->get_1($columnName);
                if (($columnValue === null)) {
                    $columnValue = $this->stringUtil->EMPTY_STRING;
                } else {
                    $columnValue = (new \org\allbinary\logic\string\regex\replace\Replace())->jinit_Replace_2($this->sqlStrings->CLOSE_QUOTE, $this->ESCAPE_QUOTES)->all_1($columnValue);
                }
                $stringBuffer->append_1($this->getValue_1($columnValue));
                $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
                if (($i < \JR::i32($size - 1))) {
                    $stringBuffer->append_1($this->commonSeps->COMMA);
                }
            }
            $stringBuffer->append_1($this->sqlStrings->WHERE);
            $set = $whereKeyValuePairs->keySet_0();
            $keyArray2 = $set->toArray_0();
            $size2 = \count($keyArray2);
            $i = 0;
            for (; ($i < $size2); $i = \JR::i32($i + 1)) {
                $key = $keyArray2[$i];
                $value = $whereKeyValuePairs->get_1($key);
                {
                    $stringBuffer->append_1($key);
                    $stringBuffer->append_1($this->sqlStrings->EQUAL_QUOTE);
                    $stringBuffer->append_1($this->getValue_1($value));
                    $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
                    if (($i < \JR::i32($size2 - 1))) {
                        $stringBuffer->append_1($this->sqlStrings->AND);
                    }
                }
            }
            $sqlStatement = $stringBuffer->toString_0();
            $this->executeSQLStatement_1($sqlStatement);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3((\JR::str($this->SUCCESS_SQL_STATEMENT) . \JR::s($sqlStatement)), $this, $this->METHOD_UPDATE_WHERE);
            }
        } catch (\Throwable $jxN74158) {
            $jcN74158 = \JR::caught($jxN74158);
            if (($jcN74158 instanceof \java\lang\Exception)) {
                $e = $jcN74158;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4(\JR::arith('PLUS', $this->FAILED_SQL_STATEMENT, $stringBuffer), $this, $this->METHOD_UPDATE_WHERE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN74158;
            }
        }
    }
    public function deleteWhere_2($key, $value) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->DELETE);
        $stringBuffer->append_1($this->sqlStrings->FROM);
        $stringBuffer->append_1($this->getTableName_0());
        $stringBuffer->append_1($this->sqlStrings->WHERE);
        $stringBuffer->append_1($key);
        $stringBuffer->append_1($this->sqlStrings->EQUAL_QUOTE);
        $stringBuffer->append_1($value);
        $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
        try {
            $sqlStatement = $stringBuffer->toString_0();
            $this->executeSQLStatement_1($sqlStatement);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3((\JR::str($this->SUCCESS_SQL_STATEMENT) . \JR::s($sqlStatement)), $this, $this->METHOD_DELETE_WHERE);
            }
        } catch (\Throwable $jxN76514) {
            $jcN76514 = \JR::caught($jxN76514);
            if (($jcN76514 instanceof \java\lang\Exception)) {
                $e = $jcN76514;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4((\JR::str($this->FAILED_SQL_STATEMENT) . \JR::s($stringBuffer->toString_0())), $this, $this->METHOD_DELETE_WHERE, $e);
            }
            } else {
                throw $jxN76514;
            }
        }
    }
    public function deleteWhere_1($keysAndValues) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->DELETE);
        $stringBuffer->append_1($this->sqlStrings->FROM);
        $stringBuffer->append_1($this->getTableName_0());
        $stringBuffer->append_1($this->sqlStrings->WHERE);
        try {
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
            $this->executeSQLStatement_1($sqlStatement);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3((\JR::str($this->SUCCESS_SQL_STATEMENT) . \JR::s($sqlStatement)), $this, $this->METHOD_DELETE_WHERE);
            }
        } catch (\Throwable $jxN77187) {
            $jcN77187 = \JR::caught($jxN77187);
            if (($jcN77187 instanceof \java\lang\Exception)) {
                $e = $jcN77187;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4((\JR::str($this->FAILED_SQL_STATEMENT) . \JR::s($stringBuffer->toString_0())), $this, $this->METHOD_DELETE_WHERE, $e);
            }
            } else {
                throw $jxN77187;
            }
        }
    }
    public function insert_1($values) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->INSERT_INTO);
        $stringBuffer->append_1($this->getTableName_0());
        $stringBuffer->append_1($this->sqlStrings->VALUES);
        try {
            $i = 0;
            for (; ($i < \JR::i32($values->size_0() - 1)); $i = \JR::i32($i + 1)) {
                $value = $this->getValue_1($values->get_1($i));
                $value = (new \org\allbinary\logic\string\regex\replace\Replace())->jinit_Replace_2($this->sqlStrings->ESCAPE, $this->sqlStrings->DOUBLE_ESCAPE)->all_1($value);
                $stringBuffer->append_1($value);
                $stringBuffer->append_1($this->sqlStrings->SINGLE_QUOTE_COMMA_SEP);
            }
            $value = $this->getValue_1($values->get_1(\JR::i32($values->size_0() - 1)));
            $value = (new \org\allbinary\logic\string\regex\replace\Replace())->jinit_Replace_2($this->sqlStrings->ESCAPE, $this->sqlStrings->DOUBLE_ESCAPE)->all_1($value);
            $stringBuffer->append_1($value);
            $stringBuffer->append_1($this->INSERT_END);
            $sqlStatement = $stringBuffer->toString_0();
            $this->executeSQLStatement_1($sqlStatement);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3((\JR::str($this->SUCCESS_SQL_STATEMENT) . \JR::s($sqlStatement)), $this, $this->INSERT);
            }
        } catch (\Throwable $jxN78402) {
            $jcN78402 = \JR::caught($jxN78402);
            if (($jcN78402 instanceof \java\lang\Exception)) {
                $e = $jcN78402;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4((\JR::str($this->FAILED_SQL_STATEMENT) . \JR::s($stringBuffer->toString_0())), $this, $this->INSERT, $e);
            }
            } else {
                throw $jxN78402;
            }
        }
    }
    public function getRow_1($keysAndValues) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->SELECT_ALL_FROM);
        $stringBuffer->append_1($this->getTableName_0());
        $stringBuffer->append_1($this->sqlStrings->WHERE);
        try {
            $result = null;
            $set = $keysAndValues->keySet_0();
            $keyArray = $set->toArray_0();
            $size = \count($keyArray);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $key = $keyArray[$index];
                $value = \JR::newString($keysAndValues->get_1($key));
                $stringBuffer->append_1($key);
                $stringBuffer->append_1($this->sqlStrings->EQUAL_QUOTE);
                $stringBuffer->append_1($this->getValue_1($value));
                $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
                if (($index < \JR::i32($size - 1))) {
                    $stringBuffer->append_1($this->sqlStrings->AND);
                }
            }
            $sqlStatement = $stringBuffer->toString_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3((\JR::s($this->sqlStrings->SQL_STATEMENT_LABEL) . \JR::s($sqlStatement)), $this, $this->METHOD_GET_ROW);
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
                    $this->logUtil->putF_3((\JR::s($this->ROW_VALUE_LABEL) . \JR::s($result->toString_0())), $this, $this->METHOD_GET_ROW);
                }
                return $result;
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->putF_3($this->NO_RESULTS_IN_RESULT_SET, $this, $this->METHOD_GET_ROW);
            }
            return null;
        } catch (\Throwable $jxN79579) {
            $jcN79579 = \JR::caught($jxN79579);
            if (($jcN79579 instanceof \java\lang\Exception)) {
                $e = $jcN79579;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4(\JR::arith('PLUS', $this->FAILED_SQL_STATEMENT, $stringBuffer), $this, $this->METHOD_GET_ROW, $e);
            }
            return null;
            } else {
                throw $jxN79579;
            }
        }
    }
    public function getRows_1($keysAndValues) {
        return $this->getRows_2($keysAndValues, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }
    public function getRows_2($keysAndValues, $more) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->SELECT_ALL_FROM);
        $stringBuffer->append_1($this->getTableName_0());
        $stringBuffer->append_1($this->sqlStrings->WHERE);
        try {
            $rows = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $set = $keysAndValues->keySet_0();
            $keyArray = $set->toArray_0();
            $size = \count($keyArray);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $key = $keyArray[$index];
                $value = \JR::newString($keysAndValues->get_1($key));
                $stringBuffer->append_1($key);
                $stringBuffer->append_1($this->sqlStrings->EQUAL_QUOTE);
                $stringBuffer->append_1($this->getValue_1($value));
                $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
                if (($index < \JR::i32($size - 1))) {
                    $stringBuffer->append_1($this->sqlStrings->AND);
                }
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3((\JR::s($this->sqlStrings->SQL_STATEMENT_LABEL) . \JR::str($stringBuffer)), $this, $this->METHOD_GET_ROWS);
            }
            $stringBuffer->append_1($more);
            $sqlStatement = $stringBuffer->toString_0();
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
                $resultAsString = $result->toString_0();
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3((\JR::s($this->GET_ROW) . \JR::s($resultAsString)), $this, $this->METHOD_GET_ROWS);
                }
                $rows->add_1($result);
            }
            return $rows;
        } catch (\Throwable $jxN81627) {
            $jcN81627 = \JR::caught($jxN81627);
            if (($jcN81627 instanceof \java\lang\Exception)) {
                $e = $jcN81627;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4(\JR::arith('PLUS', $this->FAILED_SQL_STATEMENT, $stringBuffer), $this, $this->METHOD_GET_ROWS, $e);
            }
            return null;
            } else {
                throw $jxN81627;
            }
        }
    }
    public function getAllRows_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->SELECT_ALL_FROM);
        $stringBuffer->append_1($this->getTableName_0());
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3((\JR::s($this->sqlStrings->SQL_STATEMENT_LABEL) . \JR::str($stringBuffer)), $this, $this->METHOD_GET_ALL_ROWS);
            }
            $rows = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $sqlStatement = $stringBuffer->toString_0();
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
                    $this->logUtil->putF_3((\JR::s($this->ROW_VALUES_LABEL) . \JR::s($result->toString_0())), $this, $this->METHOD_GET_ALL_ROWS);
                }
                $rows->add_1($result);
            }
            return $rows;
        } catch (\Throwable $jxN83591) {
            $jcN83591 = \JR::caught($jxN83591);
            if (($jcN83591 instanceof \java\lang\Exception)) {
                $e = $jcN83591;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4(\JR::arith('PLUS', $this->FAILED_SQL_STATEMENT, $stringBuffer), $this, $this->METHOD_GET_ALL_ROWS, $e);
            }
            return null;
            } else {
                throw $jxN83591;
            }
        }
    }
    public function getRowsWhereBetween_4($whereKeyValuePairs, $betweenColumn, $smallest, $largest) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->SELECT_ALL_FROM);
        $stringBuffer->append_1($this->getTableName_0());
        try {
            $rows = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $stringBuffer->append_1($this->sqlStrings->WHERE);
            $set = $whereKeyValuePairs->keySet_0();
            $key = null;
            $value = null;
            $keyArray = $set->toArray_0();
            $size = \count($keyArray);
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $key = $keyArray[$index];
                $value = $whereKeyValuePairs->get_1($key);
                $stringBuffer->append_1($key);
                $stringBuffer->append_1($this->sqlStrings->EQUAL_QUOTE);
                $stringBuffer->append_1($this->getValue_1($value));
                $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
                $stringBuffer->append_1($this->sqlStrings->AND);
            }
            $stringBuffer->append_1($betweenColumn);
            $stringBuffer->append_1($this->sqlStrings->MORE_THAN_QUOTE);
            $stringBuffer->append_1($smallest);
            $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
            $stringBuffer->append_1($this->sqlStrings->AND);
            $stringBuffer->append_1($betweenColumn);
            $stringBuffer->append_1($this->sqlStrings->LESS_THAN_QUOTE);
            $stringBuffer->append_1($largest);
            $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
            $sqlStatement = $stringBuffer->toString_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3((\JR::s($this->sqlStrings->SQL_STATEMENT_LABEL) . \JR::s($sqlStatement)), $this, $this->METHOD_GET_ROWS_WHERE_BETWEEN);
            }
            $rset = $this->executeSQLStatement_1($sqlStatement);
            $resultSetMetaData = $rset->getMetaData_0();
            $result = null;
            $columnNames = null;
            $columnCount = 0;
            $columnName = null;
            $field = null;
            while ($rset->next_0()) {
                $result = $this->stdUtil->createHashMap_0();
                $columnNames = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
                $columnCount = $resultSetMetaData->getColumnCount_0();
                $index = 1;
                for (; ($index <= $columnCount); $index = \JR::i32($index + 1)) {
                    $columnName = $resultSetMetaData->getColumnName_1($index);
                    $field = $rset->getString_1($columnName);
                    $result->put_2($columnName, $field);
                }
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3((\JR::s($this->ROW_VALUE_LABEL) . \JR::s($result->toString_0())), $this, $this->METHOD_GET_ROWS_WHERE_BETWEEN);
                }
                $rows->add_1($result);
            }
            return $rows;
        } catch (\Throwable $jxN84798) {
            $jcN84798 = \JR::caught($jxN84798);
            if (($jcN84798 instanceof \java\lang\Exception)) {
                $e = $jcN84798;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4(\JR::arith('PLUS', $this->FAILED_SQL_STATEMENT, $stringBuffer), $this, $this->METHOD_GET_ROWS_WHERE_BETWEEN, $e);
            }
            return null;
            } else {
                throw $jxN84798;
            }
        }
    }
    public function getRowsWhereBetween_3($betweenColumn, $smallest, $largest) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->SELECT_ALL_FROM);
        $stringBuffer->append_1($this->getTableName_0());
        try {
            $rows = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $stringBuffer->append_1($this->sqlStrings->WHERE);
            $stringBuffer->append_1($betweenColumn);
            $stringBuffer->append_1($this->sqlStrings->MORE_THAN_QUOTE);
            $stringBuffer->append_1($smallest);
            $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
            $stringBuffer->append_1($this->sqlStrings->AND);
            $stringBuffer->append_1($betweenColumn);
            $stringBuffer->append_1($this->sqlStrings->LESS_THAN_QUOTE);
            $stringBuffer->append_1($largest);
            $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
            $sqlStatement = $stringBuffer->toString_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3((\JR::s($this->sqlStrings->SQL_STATEMENT_LABEL) . \JR::s($sqlStatement)), $this, $this->METHOD_GET_ROWS_WHERE_BETWEEN);
            }
            $rset = $this->executeSQLStatement_1($sqlStatement);
            $resultSetMetaData = $rset->getMetaData_0();
            $columnName = null;
            $field = null;
            $result = null;
            $columnNames = null;
            $columnCount = 0;
            while ($rset->next_0()) {
                $result = $this->stdUtil->createHashMap_0();
                $columnNames = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
                $columnCount = $resultSetMetaData->getColumnCount_0();
                $index = 1;
                for (; ($index <= $columnCount); $index = \JR::i32($index + 1)) {
                    $columnName = $resultSetMetaData->getColumnName_1($index);
                    $field = $rset->getString_1($columnName);
                    $result->put_2($columnName, $field);
                }
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3((\JR::s($this->ROW_VALUE_LABEL) . \JR::s($result->toString_0())), $this, $this->METHOD_GET_ROWS_WHERE_BETWEEN);
                }
                $rows->add_1($result);
            }
            return $rows;
        } catch (\Throwable $jxN87166) {
            $jcN87166 = \JR::caught($jxN87166);
            if (($jcN87166 instanceof \java\lang\Exception)) {
                $e = $jcN87166;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4(\JR::arith('PLUS', $this->FAILED_SQL_STATEMENT, $stringBuffer), $this, $this->METHOD_GET_ROWS_WHERE_BETWEEN, $e);
            }
            return null;
            } else {
                throw $jxN87166;
            }
        }
    }
}

\org\allbinary\logic\communication\sql\AbSqlRow::jclinit();

