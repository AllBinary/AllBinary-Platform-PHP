<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\inventory\item\permissions;

class PermissionItemsEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\user\commerce\inventory\item\permissions\PermissionItemsEntityInterface {
    public $logUtil = null;
    public $basicItemData = null;
    public $tableName = null;
    public static $jci_PermissionItemsEntity = false;

    public static function jclinit() {
        if (self::$jci_PermissionItemsEntity) {
            return;
        }
        self::$jci_PermissionItemsEntity = true;
    }

    public function initFields_PermissionItemsEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        $this->tableName = 'permissionitems';
        return $this;
    }
    public function jinit_PermissionItemsEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\InventoryDbInitInfo())->jinit_InventoryDbInitInfo_0());
        $this->initFields_PermissionItemsEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function insert_1($values) {
        try {
            parent::insert_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->INSERT);
            }
        } catch (\Throwable $jxN72162) {
            $jcN72162 = \JR::caught($jxN72162);
            if (($jcN72162 instanceof \java\lang\Exception)) {
                $e = $jcN72162;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->INSERT, $e);
            }
            } else {
                throw $jxN72162;
            }
        }
    }
    public function delete_1($value) {
        try {
            parent::deleteWhere_2($this->basicItemData->ID, $value);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->commonStrings->delete);
            }
        } catch (\Throwable $jxN72520) {
            $jcN72520 = \JR::caught($jxN72520);
            if (($jcN72520 instanceof \java\lang\Exception)) {
                $e = $jcN72520;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->delete, $e);
            }
            } else {
                throw $jxN72520;
            }
        }
    }
    public function createTableStatement_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE)->append_1($this->tableName)->append_1($this->sqlStrings->START)->append_1($this->basicItemData->ID)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($this->basicItemData->NUMBER)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$WHO)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$WHAT)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$TYPE)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$REMOTE_ADDR)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$START_TIME)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1(\org\allbinary\business\user\commerce\inventory\item\permission\PermissionItemData::$END_TIME)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($this->basicItemData->PRICE)->append_1(' DECIMAL (11,2) NOT NULL,')->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($this->sqlStrings->PRIMARY_KEY)->append_1($this->basicItemData->ID)->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function update_1($updatedValues) {
        parent::updateWhere_3($this->basicItemData->ID, $updatedValues->get_1($this->basicItemData->ID), $updatedValues);
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
}

\org\allbinary\data\tables\user\commerce\inventory\item\permissions\PermissionItemsEntity::jclinit();

