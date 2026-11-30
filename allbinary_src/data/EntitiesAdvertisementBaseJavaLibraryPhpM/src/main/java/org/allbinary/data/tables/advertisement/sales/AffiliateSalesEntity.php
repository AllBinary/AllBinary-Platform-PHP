<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\advertisement\sales;

class AffiliateSalesEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\advertisement\sales\AffiliateSalesEntityInterface {
    public $logUtil = null;
    public $tableName = null;
    public static $jci_AffiliateSalesEntity = false;

    public static function jclinit() {
        if (self::$jci_AffiliateSalesEntity) {
            return;
        }
        self::$jci_AffiliateSalesEntity = true;
    }

    public function initFields_AffiliateSalesEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tableName = 'affiliate';
        return $this;
    }
    public function jinit_AffiliateSalesEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_AffiliateSalesEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function delete_1($value) {
        try {
            parent::deleteWhere_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $value);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->commonStrings->delete);
            }
        } catch (\Throwable $jxN72069) {
            $jcN72069 = \JR::caught($jxN72069);
            if (($jcN72069 instanceof \java\lang\Exception)) {
                $e = $jcN72069;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->delete, $e);
            }
            } else {
                throw $jxN72069;
            }
        }
    }
    public function createTableStatement_0() {
        $entryData = \org\allbinary\business\entry\EntryData::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE);
        $stringBuffer->append_1($this->getTableName_0());
        $stringBuffer->append_1($this->sqlStrings->START);
        $stringBuffer->append_1($entryData->ID)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\group\GroupData::$NAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\DynamicObjectData::$NAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1($entryData->TIMECREATED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($entryData->LASTMODIFIED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($this->sqlStrings->PRIMARY_KEY)->append_1($entryData->ID)->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        $returnStr = parent::createTable_1($this->createTableStatement_0());
        return $returnStr;
    }
    public function update_1($updatedValues) {
        parent::updateWhere_3(\org\allbinary\business\entry\EntryData::getInstance_0()->ID, $updatedValues->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->ID), $updatedValues);
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
    public function insert_1($values) {
        parent::insert_1($values);
    }
}

\org\allbinary\data\tables\advertisement\sales\AffiliateSalesEntity::jclinit();

