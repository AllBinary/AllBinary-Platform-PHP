<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\category;

class CategoryEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\category\CategoryEntityInterface {
    public $logUtil = null;
    public $tableName = null;
    public static $jci_CategoryEntity = false;

    public static function jclinit() {
        if (self::$jci_CategoryEntity) {
            return;
        }
        self::$jci_CategoryEntity = true;
    }

    public function initFields_CategoryEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tableName = 'categories';
        return $this;
    }
    public function jinit_CategoryEntity_1($categoryFactoryInterface) {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\InventoryDbInitInfo())->jinit_InventoryDbInitInfo_0());
        $this->initFields_CategoryEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function jinit_CategoryEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\InventoryDbInitInfo())->jinit_InventoryDbInitInfo_0());
        $this->initFields_CategoryEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function insert_1_Category($category) {
        try {
            $categoryVector = $category->toVector_0();
            $values = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $values->add_1($categoryVector->get_1(0));
            $values->add_1($categoryVector->get_1(1));
            parent::insert_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->INSERT);
            }
        } catch (\Throwable $jxN73984) {
            $jcN73984 = \JR::caught($jxN73984);
            if (($jcN73984 instanceof \java\lang\Exception)) {
                $e = $jcN73984;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->INSERT, $e);
            }
            } else {
                throw $jxN73984;
            }
        }
    }
    public function delete_1($value) {
        try {
            parent::deleteWhere_2(\org\allbinary\business\category\CategoryData::getInstance_0()->NAME, $value);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->commonStrings->delete);
            }
        } catch (\Throwable $jxN74520) {
            $jcN74520 = \JR::caught($jxN74520);
            if (($jcN74520 instanceof \java\lang\Exception)) {
                $e = $jcN74520;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->delete, $e);
            }
            } else {
                throw $jxN74520;
            }
        }
    }
    public function createTableStatement_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE);
        $stringBuffer->append_1($this->tableName);
        $stringBuffer->append_1($this->sqlStrings->START);
        $stringBuffer->append_1(\org\allbinary\business\category\CategoryData::getInstance_0()->NAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\category\CategoryData::getInstance_0()->LEVEL);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->sqlStrings->PRIMARY_KEY);
        $stringBuffer->append_1(\org\allbinary\business\category\CategoryData::getInstance_0()->NAME);
        $stringBuffer->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function update_1($updatedValues) {
        parent::updateWhere_3(\org\allbinary\business\category\CategoryData::getInstance_0()->NAME, $updatedValues->get_1(\org\allbinary\business\category\CategoryData::getInstance_0()->NAME), $updatedValues);
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
    public function insert_1_BasicArrayList($values) {
        parent::insert_1($values);
    }
    public function insert_1($a1) {
        if (\JR::isA($a1, 'Category')) {
            return $this->insert_1_Category($a1);
        }
        if (\JR::isA($a1, 'BasicArrayList')) {
            return $this->insert_1_BasicArrayList($a1);
        }
        return $this->insert_1_Category($a1);
    }
}

\org\allbinary\data\tables\category\CategoryEntity::jclinit();

