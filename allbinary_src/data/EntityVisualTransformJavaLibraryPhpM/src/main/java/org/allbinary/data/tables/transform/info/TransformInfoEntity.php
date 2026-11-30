<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\transform\info;

class TransformInfoEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\transform\info\TransformInfoEntityInterface {
    public $logUtil = null;
    public $tableName = null;
    public $abeClientInformation = null;
    public $transformInfoFactoryInterface = null;
    public $transformInfoObjectConfigAndManipulatorFactoryInterface = null;
    public $transformInfoObjectConfigGeneratorFactoryInterface = null;
    public static $jci_TransformInfoEntity = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoEntity) {
            return;
        }
        self::$jci_TransformInfoEntity = true;
    }

    public function initFields_TransformInfoEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tableName = 'transforminfo';
        $this->abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        return $this;
    }
    public function jinit_TransformInfoEntity_3($transformInfoObjectConfigGeneratorFactoryInterface, $transformInfoObjectConfigAndManipulatorFactoryInterface, $transformInfoFactoryInterface) {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_TransformInfoEntity();
        $this->setTableName_1($this->tableName);
        $this->transformInfoObjectConfigGeneratorFactoryInterface = $transformInfoObjectConfigGeneratorFactoryInterface;
        $this->transformInfoObjectConfigAndManipulatorFactoryInterface = $transformInfoObjectConfigAndManipulatorFactoryInterface;
        $this->transformInfoFactoryInterface = $transformInfoFactoryInterface;
        return $this;
    }
    public function insert_1($values) {
        try {
            parent::insert_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->INSERT);
            }
        } catch (\Throwable $jxN75017) {
            $jcN75017 = \JR::caught($jxN75017);
            if (($jcN75017 instanceof \java\lang\Exception)) {
                $e = $jcN75017;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->INSERT, $e);
            }
            } else {
                throw $jxN75017;
            }
        }
    }
    public function delete_1($value) {
        try {
            parent::deleteWhere_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->NAME, $value);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->commonStrings->delete);
            }
        } catch (\Throwable $jxN75375) {
            $jcN75375 = \JR::caught($jxN75375);
            if (($jcN75375 instanceof \java\lang\Exception)) {
                $e = $jcN75375;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->delete, $e);
            }
            } else {
                throw $jxN75375;
            }
        }
    }
    public function get_3($name, $propertiesHashMap, $pageContext) {
        $transformInfoData = \org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0();
        $keysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $keysAndValues->put_2($transformInfoData->NAME, $name);
        $hashMap = parent::getRow_1($keysAndValues);
        if (($hashMap !== null)) {
            $anyType = $hashMap->get_1($transformInfoData->OBJECTCONFIG);
            if (($anyType !== null)) {
                $string = $anyType;
                $hashMap->put_2($transformInfoData->OBJECTCONFIG, \JR::newString(\org\allbinary\logic\control\crypt\Encoder::decode_1($string)));
            }
            $objectData = $hashMap->get_1($transformInfoData->DATA);
            if (($objectData !== null)) {
                $string = $objectData;
                $hashMap->put_2($transformInfoData->DATA, \JR::newString(\org\allbinary\logic\control\crypt\Encoder::decode_1($string)));
            }
            return $this->transformInfoFactoryInterface->getInstance_3($hashMap, $propertiesHashMap, $pageContext);
        } else {
            return null;
        }
    }
    public function getObjectConfigs_1($storeName) {
        $objectConfigVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $objectConfigColumnVector = $this->getColumnWhere_3(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->OBJECTCONFIG, \org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $storeName);
        $size = $objectConfigColumnVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $objectConfigString = $objectConfigColumnVector->get_1($i);
            $objectConfigString = \JR::newString(\org\allbinary\logic\control\crypt\Encoder::decode_1($objectConfigString));
            $objectConfigVector->add_1($this->transformInfoObjectConfigAndManipulatorFactoryInterface->getInstance_3($this->abeClientInformation, $this, \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($objectConfigString)));
        }
        return $objectConfigVector;
    }
    public function getNames_1($storeName) {
        $viewNameVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $columnVector = $this->getColumnWhere_3(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->NAME, \org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $storeName);
        $size = $columnVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $viewNameString = $columnVector->get_1($i);
            $viewNameVector->add_1($viewNameString);
        }
        return $viewNameVector;
    }
    public function createTableStatement_0() {
        $transformInfoData = \org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE);
        $stringBuffer->append_1($this->tableName);
        $stringBuffer->append_1($this->sqlStrings->START);
        $stringBuffer->append_1($transformInfoData->NAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($transformInfoData->OBJECTFILENAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($transformInfoData->OBJECT);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1($transformInfoData->OBJECTCONFIGFILENAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($transformInfoData->OBJECTCONFIG);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1($transformInfoData->TEMPLATEFILENAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($transformInfoData->TEMPLATE);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1($transformInfoData->DATAFILENAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($transformInfoData->DATA);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED);
        $stringBuffer->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->sqlStrings->PRIMARY_KEY);
        $stringBuffer->append_1($transformInfoData->NAME);
        $stringBuffer->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function update_1($updatedValues) {
        parent::updateWhere_3(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->NAME, $updatedValues->get_1(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->NAME), $updatedValues);
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
}

\org\allbinary\data\tables\transform\info\TransformInfoEntity::jclinit();

