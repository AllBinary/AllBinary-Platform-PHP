<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\context\module\storefronts;

class StoreFrontsEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\context\module\storefronts\StoreFrontsEntityInterface {
    public $logUtil = null;
    public $tableName = null;
    public static $jci_StoreFrontsEntity = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontsEntity) {
            return;
        }
        self::$jci_StoreFrontsEntity = true;
    }

    public function initFields_StoreFrontsEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tableName = 'storefronts';
        return $this;
    }
    public function jinit_StoreFrontsEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_StoreFrontsEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function insert_1($values) {
        try {
            parent::insert_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->INSERT);
            }
        } catch (\Throwable $jxN74303) {
            $jcN74303 = \JR::caught($jxN74303);
            if (($jcN74303 instanceof \java\lang\Exception)) {
                $e = $jcN74303;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->INSERT, $e);
            }
            } else {
                throw $jxN74303;
            }
        }
    }
    public function delete_1($value) {
        try {
            parent::deleteWhere_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $value);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->commonStrings->delete);
            }
        } catch (\Throwable $jxN74661) {
            $jcN74661 = \JR::caught($jxN74661);
            if (($jcN74661 instanceof \java\lang\Exception)) {
                $e = $jcN74661;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->delete, $e);
            }
            } else {
                throw $jxN74661;
            }
        }
    }
    public function getStoreFrontInterface_1($name) {
        $keysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $keysAndValues->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $name);
        $storeHashMap = parent::getRow_1($keysAndValues);
        if (($storeHashMap !== null)) {
            return (new \org\allbinary\business\context\modules\storefront\StoreFront())->jinit_StoreFront_1($storeHashMap);
        } else {
            return (new \org\allbinary\business\context\modules\storefront\StoreFront())->jinit_StoreFront_0();
        }
    }
    public function getStoreFrontNames_0() {
        $storeFrontNames = parent::getColumn_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
        return $storeFrontNames;
    }
    public function update_1($updatedValues) {
        parent::updateWhere_3(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $updatedValues->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME), $updatedValues);
    }
    public function createTableStatement_0() {
        $storeFrontData = \org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE);
        $stringBuffer->append_1($this->tableName);
        $stringBuffer->append_1($this->sqlStrings->START);
        $stringBuffer->append_1($storeFrontData->NAME);
        $stringBuffer->append_1($this->sqlTypeStrings->SIXTY_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->HOMEHOSTNAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->HOMEHOSTNAMEPATH);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->HOSTNAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->HOSTNAMEPATH);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->TESTHOMEHOSTNAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->TESTHOMEHOSTNAMEPATH);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->TESTHOSTNAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->TESTHOSTNAMEPATH);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->IMAGEPATH);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->STATICPATH);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->CATEGORYPATH);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->INVENTORYCONTROL);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->CONFIGURATION);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->SUBSTORES);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->TAGLOCATION);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->PACKAGELOCATION);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->FTP);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->FTPPATH);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->FTPUSERNAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->FTPPASSWORD);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->TESTFTP);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->TESTFTPPATH);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->TESTFTPUSERNAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($storeFrontData->TESTFTPPASSWORD);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->getInstance_0()->LASTMODIFIED);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->sqlStrings->PRIMARY_KEY);
        $stringBuffer->append_1($storeFrontData->NAME);
        $stringBuffer->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
}

\org\allbinary\data\tables\context\module\storefronts\StoreFrontsEntity::jclinit();

