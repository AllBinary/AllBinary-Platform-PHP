<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\quoterequest;

class QuoteRequestEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\user\quoterequest\QuoteRequestEntityInterface {
    public $logUtil = null;
    public $tableName = null;
    public static $jci_QuoteRequestEntity = false;

    public static function jclinit() {
        if (self::$jci_QuoteRequestEntity) {
            return;
        }
        self::$jci_QuoteRequestEntity = true;
    }

    public function initFields_QuoteRequestEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tableName = 'quoterequest';
        return $this;
    }
    public function jinit_QuoteRequestEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_QuoteRequestEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function insert_1($values) {
        try {
            parent::insert_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->INSERT);
            }
        } catch (\Throwable $jxN73355) {
            $jcN73355 = \JR::caught($jxN73355);
            if (($jcN73355 instanceof \java\lang\Exception)) {
                $e = $jcN73355;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->INSERT, $e);
            }
            } else {
                throw $jxN73355;
            }
        }
    }
    public function get_2($userName, $id) {
        $row = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $row->put_2(\org\allbinary\business\user\UserData::$USERNAME, $userName);
        $row->put_2(\org\allbinary\business\quoterequest\QuoteRequestData::getInstance_0()->ID, \java\lang\Integer::toString_1($id));
        $quoteRequestHashMap = parent::getRow_1($row);
        if (($quoteRequestHashMap !== null)) {
            return (new \org\allbinary\business\user\quoterequest\QuoteRequest())->jinit_QuoteRequest_1($quoteRequestHashMap);
        } else {
            return null;
        }
    }
    public function getIds_1($userName) {
        return parent::getColumnWhere_3(\org\allbinary\business\quoterequest\QuoteRequestData::getInstance_0()->ID, \org\allbinary\business\user\UserData::$USERNAME, $userName);
    }
    public function deleteWhere_2($key, $value) {
        try {
            parent::deleteWhere_2($key, $value);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, 'deleteWhere');
            }
        } catch (\Throwable $jxN74194) {
            $jcN74194 = \JR::caught($jxN74194);
            if (($jcN74194 instanceof \java\lang\Exception)) {
                $e = $jcN74194;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'deleteWhere', $e);
            }
            } else {
                throw $jxN74194;
            }
        }
    }
    public function createTableStatement_0() {
        $quoteRequestData = \org\allbinary\business\quoterequest\QuoteRequestData::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE)->append_1($this->tableName)->append_1($this->sqlStrings->START);
        $stringBuffer->append_1($quoteRequestData->ID)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\UserData::$USERNAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($quoteRequestData->PROJECT_INFO);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1($quoteRequestData->CUSTOMER_COMMENTS);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1($quoteRequestData->BUDGET);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1($quoteRequestData->TIMEFRAME);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1($quoteRequestData->COMMENTS);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->sqlStrings->PRIMARY_KEY);
        $stringBuffer->append_1($quoteRequestData->ID);
        $stringBuffer->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function dropTable_0() {
        $result = \JR::newString(parent::dropTable_0());
        return $result;
    }
    public function update_2($userName, $updatedValues) {
        parent::updateWhere_3(\org\allbinary\business\user\UserData::$USERNAME, $userName, $updatedValues);
    }
}

\org\allbinary\data\tables\user\quoterequest\QuoteRequestEntity::jclinit();

