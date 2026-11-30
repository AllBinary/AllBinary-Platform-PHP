<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\staticpages;

class StaticPagesEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\staticpages\StaticPagesEntityInterface {
    public $logUtil = null;
    public $basicItemData = null;
    public $TABLENAME = null;
    public static $jci_StaticPagesEntity = false;

    public static function jclinit() {
        if (self::$jci_StaticPagesEntity) {
            return;
        }
        self::$jci_StaticPagesEntity = true;
    }

    public function initFields_StaticPagesEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        $this->TABLENAME = 'staticpages';
        return $this;
    }
    public function jinit_StaticPagesEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\StaticPagesDbInitInfo())->jinit_StaticPagesDbInitInfo_0());
        $this->initFields_StaticPagesEntity();
        $this->setTableName_1($this->TABLENAME);
        return $this;
    }
    public function insert_1($values) {
        try {
            parent::insert_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->INSERT);
            }
        } catch (\Throwable $jxN73280) {
            $jcN73280 = \JR::caught($jxN73280);
            if (($jcN73280 instanceof \java\lang\Exception)) {
                $e = $jcN73280;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->INSERT, $e);
            }
            } else {
                throw $jxN73280;
            }
        }
    }
    public function getFile_2($store, $keywords) {
        $whereHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $whereHashMap->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $store);
        $whereHashMap->put_2($this->basicItemData->KEYWORDS, $keywords);
        $file = parent::getField_2($whereHashMap, \org\allbinary\logic\control\search\SearchData::$PAGE);
        return $file;
    }
    public function delete_1($keywords) {
        parent::deleteWhere_2($this->basicItemData->KEYWORDS, $keywords);
    }
    public function dropTable_0() {
        $returnStr = parent::dropTable_0();
        return $returnStr;
    }
    public function update_1($updatedValues) {
        parent::updateWhere_3($this->basicItemData->KEYWORDS, $updatedValues->get_1($this->basicItemData->KEYWORDS), $updatedValues);
    }
    public function createTableStatement_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE)->append_1($this->TABLENAME)->append_1($this->sqlStrings->START)->append_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME)->append_1($this->sqlTypeStrings->SIXTY_CHAR_COLUMN_NOT_NULL)->append_1($this->basicItemData->KEYWORDS)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\logic\control\search\SearchData::$PAGE)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1($this->sqlStrings->PRIMARY_KEY)->append_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->COMMA_SEP)->append_1($this->basicItemData->KEYWORDS)->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
}

\org\allbinary\data\tables\staticpages\StaticPagesEntity::jclinit();

