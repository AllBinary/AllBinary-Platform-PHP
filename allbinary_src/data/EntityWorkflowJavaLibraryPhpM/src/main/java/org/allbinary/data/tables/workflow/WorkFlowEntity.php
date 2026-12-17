<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\workflow;

class WorkFlowEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\workflow\WorkFlowEntityInterface {
    public $logUtil = null;
    public $abeClientInformation = null;
    public $tableName = null;
    public $METHOD_GET = null;
    public $METHOD_UPDATE = null;
    public static $jci_WorkFlowEntity = false;

    public static function jclinit() {
        if (self::$jci_WorkFlowEntity) {
            return;
        }
        self::$jci_WorkFlowEntity = true;
    }

    public function initFields_WorkFlowEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        $this->tableName = 'workflows';
        $this->METHOD_GET = 'get()';
        $this->METHOD_UPDATE = 'update';
        return $this;
    }
    public function jinit_WorkFlowEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_WorkFlowEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function insert_1($values) {
        try {
            parent::insert_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->INSERT);
            }
        } catch (\Throwable $jxN74048) {
            $jcN74048 = \JR::caught($jxN74048);
            if (($jcN74048 instanceof \java\lang\Exception)) {
                $e = $jcN74048;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->INSERT, $e);
            }
            } else {
                throw $jxN74048;
            }
        }
    }
    public function delete_2($name, $storeName) {
        try {
            $keysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $keysAndValues->put_2(\org\allbinary\logic\control\workflow\WorkFlowData::getInstance_0()->NAME, $name);
            $keysAndValues->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $storeName);
            parent::deleteWhere_1($keysAndValues);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->commonStrings->delete);
            }
        } catch (\Throwable $jxN74413) {
            $jcN74413 = \JR::caught($jxN74413);
            if (($jcN74413 instanceof \java\lang\Exception)) {
                $e = $jcN74413;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->commonStrings->delete, $e);
            }
            } else {
                throw $jxN74413;
            }
        }
    }
    public function get_2($name, $storeName) {
        try {
            $keysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $keysAndValues->put_2(\org\allbinary\logic\control\workflow\WorkFlowData::getInstance_0()->NAME, $name);
            $keysAndValues->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $storeName);
            $hashMap = parent::getRow_1($keysAndValues);
            return \org\allbinary\logic\control\workflow\DbWorkFlowFactory::getInstance_0()->getInstance_2($this->abeClientInformation, $hashMap);
        } catch (\Throwable $jxN74992) {
            $jcN74992 = \JR::caught($jxN74992);
            if (($jcN74992 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN74992;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->METHOD_GET, $e);
            }
            throw \JR::t($e);
            } else if (($jcN74992 instanceof \java\lang\Exception)) {
                $e = $jcN74992;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->METHOD_GET, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN74992;
            }
        }
    }
    public function get_1($storeName) {
        try {
            $workFlowsVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $keysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $keysAndValues->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $storeName);
            $hashMapVector = parent::getRows_1($keysAndValues);
            $size = $hashMapVector->size_0();
            $i = 0;
            for (; ($i < $size); $i = \JR::i32($i + 1)) {
                $workFlowHashMap = $hashMapVector->get_1($i);
                if (($workFlowHashMap !== null)) {
                    $workFlowsVector->add_1(\org\allbinary\logic\control\workflow\DbWorkFlowFactory::getInstance_0()->getInstance_2($this->abeClientInformation, $workFlowHashMap));
                }
            }
            return $workFlowsVector;
        } catch (\Throwable $jxN75725) {
            $jcN75725 = \JR::caught($jxN75725);
            if (($jcN75725 instanceof \java\lang\Exception)) {
                $e = $jcN75725;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->METHOD_GET, $e);
            }
            return null;
            } else {
                throw $jxN75725;
            }
        }
    }
    public function update_1($updatedValues) {
        try {
            $wherekeysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $wherekeysAndValues->put_2(\org\allbinary\logic\control\workflow\WorkFlowData::getInstance_0()->NAME, $updatedValues->get_1(\org\allbinary\logic\control\workflow\WorkFlowData::getInstance_0()->NAME));
            $wherekeysAndValues->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $updatedValues->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME));
            parent::updateWhere_2($wherekeysAndValues, $updatedValues);
        } catch (\Throwable $jxN76432) {
            $jcN76432 = \JR::caught($jxN76432);
            if (($jcN76432 instanceof \java\lang\Exception)) {
                $e = $jcN76432;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->METHOD_UPDATE, $e);
            }
            } else {
                throw $jxN76432;
            }
        }
    }
    public function createTableStatement_0() {
        $workFlowData = \org\allbinary\logic\control\workflow\WorkFlowData::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE)->append_1($this->tableName)->append_1($this->sqlStrings->START)->append_1($workFlowData->NAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1(\org\allbinary\business\DynamicObjectData::$NAME)->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL)->append_1($workFlowData->DATA)->append_1($this->sqlTypeStrings->BLOB_NOT_NULL)->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->TIMECREATED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED)->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL)->append_1($this->sqlStrings->PRIMARY_KEY)->append_1($workFlowData->NAME)->append_1($this->sqlStrings->END);
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
}

\org\allbinary\data\tables\workflow\WorkFlowEntity::jclinit();

