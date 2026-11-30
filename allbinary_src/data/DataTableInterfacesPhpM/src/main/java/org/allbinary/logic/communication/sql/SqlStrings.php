<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\sql;

class SqlStrings extends \java\lang\Object_ {
    public $CREATE_DATABASE = null;
    public $DROP_TABLE = null;
    public $CREATE_TABLE = null;
    public $START = null;
    public $SELECT = null;
    public $FROM = null;
    public $SELECT_ALL = null;
    public $WHERE = null;
    public $AND = null;
    public $UPDATE = null;
    public $SET = null;
    public $SELECT_ALL_FROM = null;
    public $DELETE = null;
    public $LIKE_QUOTE = null;
    public $INSERT_INTO = null;
    public $VALUES = null;
    public $ORDER_BY = null;
    public $COUNT = null;
    public $ASC = null;
    public $DESC = null;
    public $PRIMARY_KEY = null;
    public $END = null;
    public $EQUAL_QUOTE = null;
    public $CLOSE_QUOTE = null;
    public $EQUAL_QUOTE_NO_SPACE = null;
    public $ESCAPE = null;
    public $DOUBLE_ESCAPE = null;
    public $MORE_THAN_QUOTE = null;
    public $LESS_THAN_QUOTE = null;
    public $SINGLE_QUOTE_COMMA_SEP = null;
    public $ID = null;
    public $SQL_STATEMENT_LABEL = null;
    public $COLUMN_VALUE = null;
    public $CREATE_RETURN = null;
    public $FIELD_VALUE = null;
    public static $jci_SqlStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SqlStrings) {
            return;
        }
        self::$jci_SqlStrings = true;
        self::$instance = (new \org\allbinary\logic\communication\sql\SqlStrings())->jinit_SqlStrings_0();
    }

    public function initFields_SqlStrings() {
        $this->CREATE_DATABASE = 'CREATE DATABASE ';
        $this->DROP_TABLE = 'DROP TABLE ';
        $this->CREATE_TABLE = 'CREATE TABLE ';
        $this->START = ' (';
        $this->SELECT = 'SELECT ';
        $this->FROM = ' FROM ';
        $this->SELECT_ALL = 'SELECT *';
        $this->WHERE = ' WHERE ';
        $this->AND = ' AND ';
        $this->UPDATE = 'UPDATE ';
        $this->SET = ' SET ';
        $this->SELECT_ALL_FROM = (\JR::s($this->SELECT_ALL) . \JR::s($this->FROM));
        $this->DELETE = 'DELETE';
        $this->LIKE_QUOTE = " LIKE \"";
        $this->INSERT_INTO = 'INSERT INTO ';
        $this->VALUES = ' VALUES (\'';
        $this->ORDER_BY = 'ORDER BY';
        $this->COUNT = 'COUNT(';
        $this->ASC = 'ASC';
        $this->DESC = 'DESC';
        $this->PRIMARY_KEY = 'PRIMARY KEY(';
        $this->END = ') )';
        $this->EQUAL_QUOTE = " = \"";
        $this->CLOSE_QUOTE = \org\allbinary\string\CommonSeps::getInstance_0()->QUOTE;
        $this->EQUAL_QUOTE_NO_SPACE = "=\"";
        $this->ESCAPE = "\\";
        $this->DOUBLE_ESCAPE = "\\\\";
        $this->MORE_THAN_QUOTE = " > \"";
        $this->LESS_THAN_QUOTE = " < \"";
        $this->SINGLE_QUOTE_COMMA_SEP = '\',\'';
        $this->ID = 'ID';
        $this->SQL_STATEMENT_LABEL = 'SQL Statement: ';
        $this->COLUMN_VALUE = "\nColumn Value: ";
        $this->CREATE_RETURN = ' Created Successfully';
        $this->FIELD_VALUE = "\nField Value: ";
        return $this;
    }

    public function jinit_SqlStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_SqlStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\communication\sql\SqlStrings::jclinit();

