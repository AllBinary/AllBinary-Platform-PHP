<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\inventory\item;

class InventoryEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityInterface {
    public $logUtil = null;
    public $basicItemData = null;
    public $tableName = null;
    public static $jci_InventoryEntity = false;

    public static function jclinit() {
        if (self::$jci_InventoryEntity) {
            return;
        }
        self::$jci_InventoryEntity = true;
    }

    public function initFields_InventoryEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        $this->tableName = 'basicinventory';
        return $this;
    }
    public function jinit_InventoryEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\InventoryDbInitInfo())->jinit_InventoryDbInitInfo_0());
        $this->initFields_InventoryEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function insert_1($values) {
        try {
            parent::insert_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->INSERT);
            }
        } catch (\Throwable $jxN74954) {
            $jcN74954 = \JR::caught($jxN74954);
            if (($jcN74954 instanceof \java\lang\Exception)) {
                $e = $jcN74954;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->INSERT, $e);
            }
            } else {
                throw $jxN74954;
            }
        }
    }
    public function delete_1($value) {
        try {
            parent::deleteWhere_2($this->basicItemData->ID, $value);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->commonStrings->delete);
            }
        } catch (\Throwable $jxN75312) {
            $jcN75312 = \JR::caught($jxN75312);
            if (($jcN75312 instanceof \java\lang\Exception)) {
                $e = $jcN75312;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->delete, $e);
            }
            } else {
                throw $jxN75312;
            }
        }
    }
    public function getItems_1($storeFrontInterface) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
            $this->logUtil->putF_3(('Getting Items For: ' . \JR::s($storeFrontInterface->getName_0())), $this, 'getItems');
        }
        $itemVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $keysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $itemHashMapVector = parent::getRows_1($keysAndValues);
        $size = $itemHashMapVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $itemHashMap = $itemHashMapVector->get_1($i);
            if (($itemHashMap !== null)) {
                $category = $itemHashMap->get_1($this->basicItemData->CATEGORY);
                if (((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($category)) && \JS::startsWith_1($category, $storeFrontInterface->getCategoryPath_0()))) {
                    $itemVector->add_1((new \org\allbinary\business\user\commerce\inventory\item\BasicItem())->jinit_BasicItem_1($itemHashMap));
                }
            }
        }
        return $itemVector;
    }
    public function getItem_1($id) {
        $keysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $keysAndValues->put_2($this->basicItemData->ID, $id);
        $itemHashMap = parent::getRow_1($keysAndValues);
        if (($itemHashMap !== null)) {
            return (new \org\allbinary\business\user\commerce\inventory\item\BasicItem())->jinit_BasicItem_1($itemHashMap);
        } else {
            return null;
        }
    }
    public function getWeight_1($id) {
        return parent::getField_3($this->basicItemData->ID, $id, $this->basicItemData->WEIGHT);
    }
    public function createTableStatement_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE);
        $stringBuffer->append_1($this->tableName);
        $stringBuffer->append_1($this->sqlStrings->START);
        $stringBuffer->append_1($this->basicItemData->ID);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->NUMBER);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->INBASKETS);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->WEIGHT);
        $stringBuffer->append_1(' VARCHAR(20) NOT NULL,');
        $stringBuffer->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->NEWORUSED);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->SUMMARY);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->DISTRIBUTOR);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->IDUSEDBYDISTRIBUTOR);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->PRODUCEDBY);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->PRODUCTIONDATE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->STARTPRODUCTIONDATE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->DESCRIPTION);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->KEYWORDS);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->CATEGORY);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->TYPE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->SMALLIMAGE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->MEDIUMIMAGE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->LARGEIMAGE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->PRICE);
        $stringBuffer->append_1(' VARCHAR(20) NOT NULL,');
        $stringBuffer->append_1($this->basicItemData->COMMENT);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->CUSTOMS);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->DOWNLOADS);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->GROUPS);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->OPTIONS);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->PERMISSIONS);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->SPECIALS);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->sqlStrings->PRIMARY_KEY);
        $stringBuffer->append_1($this->basicItemData->ID);
        $stringBuffer->append_1($this->sqlStrings->END);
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
    public function deleteWhere_2($key, $value) {
        parent::deleteWhere_2($key, $value);
    }
}

\org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntity::jclinit();

