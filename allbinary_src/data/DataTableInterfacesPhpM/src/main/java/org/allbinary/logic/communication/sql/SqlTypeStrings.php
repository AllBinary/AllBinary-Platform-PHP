<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\sql;

class SqlTypeStrings extends \java\lang\Object_ {
    public $CHAR_COLUMN = null;
    public $INT_COLUMN = null;
    public $MAX_SIZE = null;
    public $SIXTY_SIZE = null;
    public $NOT_NULL = null;
    public $ONE_SIZE = null;
    public $TWO_SIZE = null;
    public $THREE_SIZE = null;
    public $SIX_SIZE = null;
    public $ELEVEN_SIZE = null;
    public $TWELVE_SIZE = null;
    public $ONE_KB_CHAR_COLUMN = null;
    public $MAX_CHAR_COLUMN = null;
    public $MAX_CHAR_COLUMN_NOT_NULL = null;
    public $SIXTY_CHAR_COLUMN_NOT_NULL = null;
    public $ONE_CHAR_COLUMN_NOT_NULL = null;
    public $SIX_CHAR_COLUMN_NOT_NULL = null;
    public $TWELVE_CHAR_COLUMN_NOT_NULL = null;
    public $TWO_INT_NOT_NULL = null;
    public $THREE_INT_NOT_NULL = null;
    public $FOUR_INT_NOT_NULL = null;
    public $MAX_INT_NOT_NULL = null;
    public $MAX_INT_UNSIGNED = null;
    public $MAX_INT_UNSIGNED_NOT_NULL = null;
    public $MAX_BIG_INT_NOT_NULL = null;
    public $MAX_BIG_INT_UNSIGNED = null;
    public $MAX_BIG_INT_UNSIGNED_NOT_NULL = null;
    public $MAX_BIG_INT_UNSIGNED_AUTO_INCREMENT_NOT_NULL = null;
    public $LONG_BLOB = null;
    public $BLOB = null;
    public $BLOB_NOT_NULL = null;
    public static $jci_SqlTypeStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SqlTypeStrings) {
            return;
        }
        self::$jci_SqlTypeStrings = true;
        self::$instance = (new \org\allbinary\logic\communication\sql\SqlTypeStrings())->jinit_SqlTypeStrings_0();
    }

    public function initFields_SqlTypeStrings() {
        $this->CHAR_COLUMN = 'VARCHAR';
        $this->INT_COLUMN = 'VARCHAR';
        $this->MAX_SIZE = '(255)';
        $this->SIXTY_SIZE = '(60)';
        $this->NOT_NULL = 'NOT NULL';
        $this->ONE_SIZE = '(1)';
        $this->TWO_SIZE = '(2)';
        $this->THREE_SIZE = '(3)';
        $this->SIX_SIZE = '(6)';
        $this->ELEVEN_SIZE = '(11)';
        $this->TWELVE_SIZE = '(12)';
        $this->ONE_KB_CHAR_COLUMN = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($this->CHAR_COLUMN)->append_1('(1024)')->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COMMA_SEP)->toString_0();
        $this->MAX_CHAR_COLUMN = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($this->CHAR_COLUMN)->append_1($this->MAX_SIZE)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COMMA_SEP)->toString_0();
        $this->MAX_CHAR_COLUMN_NOT_NULL = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($this->CHAR_COLUMN)->append_1($this->MAX_SIZE)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($this->NOT_NULL)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COMMA_SEP)->toString_0();
        $this->SIXTY_CHAR_COLUMN_NOT_NULL = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($this->CHAR_COLUMN)->append_1($this->SIXTY_SIZE)->append_1($this->NOT_NULL)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COMMA_SEP)->toString_0();
        $this->ONE_CHAR_COLUMN_NOT_NULL = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($this->CHAR_COLUMN)->append_1($this->ONE_SIZE)->append_1($this->NOT_NULL)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COMMA_SEP)->toString_0();
        $this->SIX_CHAR_COLUMN_NOT_NULL = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($this->CHAR_COLUMN)->append_1($this->SIX_SIZE)->append_1($this->NOT_NULL)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COMMA_SEP)->toString_0();
        $this->TWELVE_CHAR_COLUMN_NOT_NULL = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($this->CHAR_COLUMN)->append_1($this->TWELVE_SIZE)->append_1($this->NOT_NULL)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COMMA_SEP)->toString_0();
        $this->TWO_INT_NOT_NULL = ' INT(2) NOT NULL, ';
        $this->THREE_INT_NOT_NULL = ' INT(3) NOT NULL, ';
        $this->FOUR_INT_NOT_NULL = ' INT(4) NOT NULL, ';
        $this->MAX_INT_NOT_NULL = ' INT(11) NOT NULL, ';
        $this->MAX_INT_UNSIGNED = ' INT(11) UNSIGNED, ';
        $this->MAX_INT_UNSIGNED_NOT_NULL = ' INT(11) UNSIGNED NOT NULL, ';
        $this->MAX_BIG_INT_NOT_NULL = ' BIGINT(19) NOT NULL, ';
        $this->MAX_BIG_INT_UNSIGNED = ' BIGINT(19) UNSIGNED, ';
        $this->MAX_BIG_INT_UNSIGNED_NOT_NULL = ' BIGINT(19) UNSIGNED NOT NULL, ';
        $this->MAX_BIG_INT_UNSIGNED_AUTO_INCREMENT_NOT_NULL = ' BIGINT(19) UNSIGNED AUTO_INCREMENT NOT NULL,';
        $this->LONG_BLOB = ' LONGBLOB, ';
        $this->BLOB = ' BLOB, ';
        $this->BLOB_NOT_NULL = ' BLOB NOT NULL, ';
        return $this;
    }

    public function jinit_SqlTypeStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_SqlTypeStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\communication\sql\SqlTypeStrings::jclinit();

