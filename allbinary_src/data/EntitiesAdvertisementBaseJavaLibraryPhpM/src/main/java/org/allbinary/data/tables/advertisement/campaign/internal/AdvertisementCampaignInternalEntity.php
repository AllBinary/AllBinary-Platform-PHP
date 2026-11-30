<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\advertisement\campaign\internal;

class AdvertisementCampaignInternalEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\advertisement\campaign\internal\AdvertisementCampaignInternalEntityInterface {
    public $logUtil = null;
    public $tableName = null;
    public static $jci_AdvertisementCampaignInternalEntity = false;

    public static function jclinit() {
        if (self::$jci_AdvertisementCampaignInternalEntity) {
            return;
        }
        self::$jci_AdvertisementCampaignInternalEntity = true;
    }

    public function initFields_AdvertisementCampaignInternalEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tableName = 'adCampaignInternal';
        return $this;
    }
    public function jinit_AdvertisementCampaignInternalEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_AdvertisementCampaignInternalEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function delete_1($value) {
        try {
            parent::deleteWhere_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $value);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->commonStrings->delete);
            }
        } catch (\Throwable $jxN73634) {
            $jcN73634 = \JR::caught($jxN73634);
            if (($jcN73634 instanceof \java\lang\Exception)) {
                $e = $jcN73634;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->delete, $e);
            }
            } else {
                throw $jxN73634;
            }
        }
    }
    public function getCampaignsInStore_1($storeName) {
        $keysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $keysAndValues->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $storeName);
        $hashMapVector = parent::getRows_1($keysAndValues);
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = $hashMapVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $hashMap = $hashMapVector->get_1($index);
            if (($hashMap !== null)) {
                $vector->add_1((new \org\allbinary\business\advertisement\campaign\AdvertisementCampaign())->jinit_AdvertisementCampaign_1($hashMap));
            }
        }
        return (new \org\allbinary\business\advertisement\campaign\AdvertisementCampaigns())->jinit_AdvertisementCampaigns_1($vector);
    }
    public function get_2($storeName, $name) {
        $keysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $keysAndValues->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $storeName);
        $keysAndValues->put_2(\org\allbinary\business\advertisement\campaign\AdvertisementCampaignData::getInstance_0()->NAME, $name);
        $hashMap = parent::getRow_1($keysAndValues);
        if (($hashMap !== null)) {
            return (new \org\allbinary\business\advertisement\campaign\AdvertisementCampaign())->jinit_AdvertisementCampaign_1($hashMap);
        } else {
            return null;
        }
    }
    public function update_1($updatedValues) {
        parent::updateWhere_3(\org\allbinary\business\entry\EntryData::getInstance_0()->getInstance_0()->ID, $updatedValues->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->getInstance_0()->ID), $updatedValues);
    }
    public function createTableStatement_0() {
        $entryData = \org\allbinary\business\entry\EntryData::getInstance_0()->getInstance_0();
        $advertisementCampaignData = \org\allbinary\business\advertisement\campaign\AdvertisementCampaignData::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE);
        $stringBuffer->append_1($this->getTableName_0());
        $stringBuffer->append_1($this->sqlStrings->START);
        $stringBuffer->append_1($entryData->ID)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1($advertisementCampaignData->NAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1($advertisementCampaignData->DESCRIPTION)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1($advertisementCampaignData->CONFIG)->append_1($this->sqlTypeStrings->BLOB_NOT_NULL)->append_1(\org\allbinary\business\time\TimeData::getInstance_0()->START)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1(\org\allbinary\business\time\TimeData::getInstance_0()->END)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($entryData->TIMECREATED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($entryData->LASTMODIFIED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($this->sqlStrings->PRIMARY_KEY)->append_1($entryData->ID)->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        $returnStr = parent::createTable_1($this->createTableStatement_0());
        return $returnStr;
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
    public function insert_1($values) {
        parent::insert_1($values);
    }
}

\org\allbinary\data\tables\advertisement\campaign\internal\AdvertisementCampaignInternalEntity::jclinit();

