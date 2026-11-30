<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\sql;

class AbSqlBean extends \org\allbinary\logic\communication\sql\AbSqlRow {
    public $logUtil = null;
    public $METHOD_GET_FIELD = null;
    public $METHOD_IS_SUBSET_OF_ENTRY = null;
    public static $jci_AbSqlBean = false;

    public static function jclinit() {
        if (self::$jci_AbSqlBean) {
            return;
        }
        self::$jci_AbSqlBean = true;
    }

    public function initFields_AbSqlBean() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->METHOD_GET_FIELD = 'getField';
        $this->METHOD_IS_SUBSET_OF_ENTRY = 'isSubsetOfEntry';
        return $this;
    }
    public function jinit_AbSqlBean_1($databaseConnectionInfoInterface) {
        $this->jinit_AbSqlRow_1($databaseConnectionInfoInterface);
        $this->initFields_AbSqlBean();
        return $this;
    }
    public function getField_3($key, $value, $requestedField) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->SELECT);
        $stringBuffer->append_1($requestedField);
        $stringBuffer->append_1($this->sqlStrings->FROM);
        $stringBuffer->append_1($this->getTableName_0());
        $stringBuffer->append_1($this->sqlStrings->WHERE);
        $stringBuffer->append_1($key);
        $stringBuffer->append_1($this->sqlStrings->EQUAL_QUOTE);
        $stringBuffer->append_1($value);
        $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
        $sqlStatement = $stringBuffer->toString_0();
        try {
            $field = $this->stringUtil->EMPTY_STRING;
            $rset = $this->executeSQLStatement_1($sqlStatement);
            while ($rset->next_0()) {
                $field = $rset->getString_1($requestedField);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $stringBuffer->delete_2(0, $stringBuffer->length_0());
                    $stringBuffer->append_1($this->sqlStrings->SQL_STATEMENT_LABEL);
                    $stringBuffer->append_1($sqlStatement);
                    $stringBuffer->append_1($this->sqlStrings->FIELD_VALUE);
                    $stringBuffer->append_1($field);
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->METHOD_GET_FIELD);
                }
                return $field;
            }
            return null;
        } catch (\Throwable $jxN72025) {
            $jcN72025 = \JR::caught($jxN72025);
            if (($jcN72025 instanceof \java\lang\Exception)) {
                $e = $jcN72025;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4((\JR::str($this->FAILED_SQL_STATEMENT) . \JR::s($sqlStatement)), $this, $this->METHOD_GET_FIELD, $e);
            }
            return (\JR::str($this->FAILED_SQL_STATEMENT) . \JR::s($sqlStatement));
            } else {
                throw $jxN72025;
            }
        }
    }
    public function getField_2($keysAndValues, $requestedField) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->SELECT);
        $stringBuffer->append_1($requestedField);
        $stringBuffer->append_1($this->sqlStrings->FROM);
        $stringBuffer->append_1($this->getTableName_0());
        $stringBuffer->append_1($this->sqlStrings->WHERE);
        try {
            $field = $this->stringUtil->EMPTY_STRING;
            $set = $keysAndValues->keySet_0();
            $keyArray = $set->toArray_0();
            $size = \count($keyArray);
            $key = null;
            $value = null;
            $i = 0;
            for (; ($i < $size); $i = \JR::i32($i + 1)) {
                $key = $keyArray[$i];
                $value = \JR::newString($keysAndValues->get_1($key));
                $stringBuffer->append_1($key);
                $stringBuffer->append_1($this->sqlStrings->EQUAL_QUOTE);
                $stringBuffer->append_1($value);
                $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
                if (($i < \JR::i32($size - 1))) {
                    $stringBuffer->append_1($this->sqlStrings->AND);
                }
            }
            $sqlStatement = $stringBuffer->toString_0();
            $rset = $this->executeSQLStatement_1($sqlStatement);
            while ($rset->next_0()) {
                $field = $rset->getString_1($requestedField);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $stringBuffer->delete_2(0, $stringBuffer->length_0());
                    $stringBuffer->append_1($this->sqlStrings->SQL_STATEMENT_LABEL);
                    $stringBuffer->append_1($sqlStatement);
                    $stringBuffer->append_1($this->sqlStrings->FIELD_VALUE);
                    $stringBuffer->append_1($field);
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->METHOD_GET_FIELD);
                }
                return $field;
            }
            return null;
        } catch (\Throwable $jxN73065) {
            $jcN73065 = \JR::caught($jxN73065);
            if (($jcN73065 instanceof \java\lang\Exception)) {
                $e = $jcN73065;
            $sqlStatement = $stringBuffer->toString_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4((\JR::str($this->FAILED_SQL_STATEMENT) . \JR::s($sqlStatement)), $this, $this->METHOD_GET_FIELD, $e);
            }
            return (\JR::str($this->FAILED_SQL_STATEMENT) . \JR::s($sqlStatement));
            } else {
                throw $jxN73065;
            }
        }
    }
    public function isSubsetOfEntry_3($key, $value, $columnsAndValues) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->SELECT);
        try {
            $keyArray = $columnsAndValues->keySet_0()->toArray_0();
            $size = \count($keyArray);
            $stringBuffer->append_1($this->commonSeps->SPACE);
            $stringBuffer->append_1($key);
            $i = 0;
            for (; ($i < $size); $i = \JR::i32($i + 1)) {
                $stringBuffer->append_1($this->commonSeps->SPACE);
                $stringBuffer->append_1(\JV::toString_0($keyArray[$i]));
            }
            $stringBuffer->append_1($this->sqlStrings->FROM);
            $stringBuffer->append_1($this->getTableName_0());
            $stringBuffer->append_1($this->sqlStrings->WHERE);
            $stringBuffer->append_1($key);
            $stringBuffer->append_1($this->sqlStrings->EQUAL_QUOTE);
            $stringBuffer->append_1($value);
            $stringBuffer->append_1($this->sqlStrings->CLOSE_QUOTE);
            $sqlStatement = $stringBuffer->toString_0();
            $rset = $this->executeSQLStatement_1($sqlStatement);
            $columnName = null;
            $field = null;
            while ($rset->next_0()) {
                $keyArray2 = $columnsAndValues->keySet_0()->toArray_0();
                $size2 = \count($keyArray2);
                $i = 0;
                for (; ($i < $size2); $i = \JR::i32($i + 1)) {
                    $columnName = \JV::toString_0($keyArray2[$i]);
                    $field = \JV::toString_0($rset->getObject_1($columnName));
                    if ((\JS::compareTo_1($field, $columnsAndValues->get_1($columnName)) != 0)) {
                        return \org\allbinary\globals\GLOBALS2::$NOTASUBSET;
                    }
                }
            }
            if (($rset->getRow_0() != 1)) {
                return \org\allbinary\globals\GLOBALS2::$NOTASUBSET;
            } else {
                return \org\allbinary\globals\GLOBALS2::$ISASUBSET;
            }
        } catch (\Throwable $jxN74660) {
            $jcN74660 = \JR::caught($jxN74660);
            if (($jcN74660 instanceof \java\lang\Exception)) {
                $e = $jcN74660;
            $sqlStatement = $stringBuffer->toString_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4((\JR::str($this->FAILED_SQL_STATEMENT) . \JR::s($sqlStatement)), $this, $this->METHOD_IS_SUBSET_OF_ENTRY, $e);
            }
            return (\JR::str($this->FAILED_SQL_STATEMENT) . \JR::s($sqlStatement));
            } else {
                throw $jxN74660;
            }
        }
    }
}

\org\allbinary\logic\communication\sql\AbSqlBean::jclinit();

