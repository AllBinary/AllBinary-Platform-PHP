<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\log;

class LogTableEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\log\LogTableEntityInterface {
    public $tableName = null;
    public static $jci_LogTableEntity = false;

    public static function jclinit() {
        if (self::$jci_LogTableEntity) {
            return;
        }
        self::$jci_LogTableEntity = true;
    }

    public function initFields_LogTableEntity() {
        $this->tableName = 'log';
        return $this;
    }
    public function jinit_LogTableEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\LogDbInitInfo())->jinit_LogDbInitInfo_0());
        $this->initFields_LogTableEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function createTableStatement_0() {
        $abeHttpRequestInfoData = \org\allbinary\logic\communication\http\request\AbeHttpRequestInfoData::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE)->append_1($this->tableName)->append_1($this->sqlStrings->START)->append_1($this->sqlStrings->ID)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1($abeHttpRequestInfoData->HTTP_USER_AGENT)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1($abeHttpRequestInfoData->REMOTE_HOST)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN)->append_1($abeHttpRequestInfoData->REMOTE_ADDRESS)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1($abeHttpRequestInfoData->REQUEST_FILE_PATH)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1($abeHttpRequestInfoData->REMOTE_PORT)->append_1($this->sqlTypeStrings->MAX_INT_UNSIGNED_NOT_NULL)->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($this->sqlStrings->PRIMARY_KEY)->append_1($this->sqlStrings->ID)->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function deleteWhere_2($key, $value) {
        parent::deleteWhere_2($key, $value);
    }
    public function insert_1($values) {
        parent::insert_1($values);
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
}

\org\allbinary\data\tables\log\LogTableEntity::jclinit();

