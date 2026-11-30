<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\sql;

class AbSqlTableUtil extends \java\lang\Object_ {
    public $TABLE_LABEL = null;
    public $stringUtil = null;
    public $commonStrings = null;
    public $commonSeps = null;
    public $sqlStrings = null;
    public static $jci_AbSqlTableUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AbSqlTableUtil) {
            return;
        }
        self::$jci_AbSqlTableUtil = true;
        self::$instance = (new \org\allbinary\logic\communication\sql\AbSqlTableUtil())->jinit_AbSqlTableUtil_0();
    }

    public function initFields_AbSqlTableUtil() {
        $this->TABLE_LABEL = 'Table: ';
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->sqlStrings = \org\allbinary\logic\communication\sql\SqlStrings::getInstance_0();
        return $this;
    }

    public function jinit_AbSqlTableUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AbSqlTableUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function backupTable_1($abSqlTable) {
        $tableName = $abSqlTable->getTableName_0();
        return ((\JR::s($this->TABLE_LABEL) . \JR::s($tableName)) . ' Backup Failed');
    }
    public function restoreTable_2($abSqlTable, $portion) {
        $tableName = $abSqlTable->getTableName_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->TABLE_LABEL);
        $stringBuffer->append_1($tableName);
        $stringBuffer->append_1(' Restoration Failed');
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\logic\communication\sql\AbSqlTableUtil::jclinit();

