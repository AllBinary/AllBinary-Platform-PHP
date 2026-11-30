<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init;

class InitInfoEntity extends \org\allbinary\business\init\InitSql {
    public $NAME = null;
    public $NOTHING = null;
    public $tableName = null;
    public $tableData = null;
    public $NOT_IN_DB = null;
    public $METHOD_GET = null;
    public $METHOD_IS = null;
    public $METHOD_ADD = null;
    public $CREATED_SUCCESS = null;
    public $FAILED_TO_CREATE = null;
    public static $jci_InitInfoEntity = false;

    public static function jclinit() {
        if (self::$jci_InitInfoEntity) {
            return;
        }
        self::$jci_InitInfoEntity = true;
    }

    public function initFields_InitInfoEntity() {
        $this->NAME = 'InitInfoEntity';
        $this->NOTHING = 'NOTHING';
        $this->tableName = 'initdata';
        $this->NOT_IN_DB = 'Not In DB';
        $this->METHOD_GET = 'get()';
        $this->METHOD_IS = 'is()';
        $this->METHOD_ADD = 'add()';
        $this->CREATED_SUCCESS = ' Created Successfully';
        $this->FAILED_TO_CREATE = 'Failed to create ';
        return $this;
    }
    public function jinit_InitInfoEntity_0() {
        $this->jinit_InitSql_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_InitInfoEntity();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->sqlStrings->CREATE_TABLE);
        $stringBuffer->append_1($this->tableName);
        $stringBuffer->append_1($this->sqlStrings->START);
        $stringBuffer->append_1($this->NOTHING);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\init\InitInfo::getInstance_0()->TESTING);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\init\InitInfo::getInstance_0()->TESTHTMLPATH);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\init\InitInfo::getInstance_0()->MAINPATH);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->sqlStrings->PRIMARY_KEY);
        $stringBuffer->append_1($this->NOTHING);
        $stringBuffer->append_1($this->sqlStrings->END);
        $this->tableData = $stringBuffer->toString_0();
        $this->setTable_1($this->tableName);
        return $this;
    }
    public function get_0() {
        try {
            $keyAndValue = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $keyAndValue->put_2($this->NOTHING, $this->NOTHING);
            $hashMap = $this->getRow_1($keyAndValue);
            if (($hashMap !== null)) {
                \org\allbinary\business\init\InitInfo::getInstance_0()->set_1($hashMap);
                return true;
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADER)) {
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3($this->NOT_IN_DB, $this->NAME, $this->METHOD_GET);
                }
                return false;
            }
        } catch (\Throwable $jxN72938) {
            $jcN72938 = \JR::caught($jxN72938);
            if (($jcN72938 instanceof \java\lang\Exception)) {
                $e = $jcN72938;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this->NAME, $this->METHOD_GET, $e);
            }
            return false;
            } else {
                throw $jxN72938;
            }
        }
    }
    public function is_0() {
        try {
            $keyAndValue = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $keyAndValue->put_2($this->NOTHING, $this->NOTHING);
            $hashMap = $this->getRow_1($keyAndValue);
            if (($hashMap !== null)) {
                return true;
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADER)) {
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3($this->NOT_IN_DB, $this->NAME, $this->METHOD_IS);
                }
                return false;
            }
        } catch (\Throwable $jxN73495) {
            $jcN73495 = \JR::caught($jxN73495);
            if (($jcN73495 instanceof \java\lang\Exception)) {
                $e = $jcN73495;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this->NAME, $this->METHOD_IS, $e);
            }
            return false;
            } else {
                throw $jxN73495;
            }
        }
    }
    public function update_0() {
        $this->updateWhere_3($this->NOTHING, $this->NOTHING, \org\allbinary\business\init\InitInfo::getInstance_0()->toHashMap_0());
    }
    public function add_0() {
        try {
            $values = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $values->add_1($this->NOTHING);
            $values->add_1(\org\allbinary\business\init\InitInfo::getInstance_0()->getTesting_0());
            $values->add_1(\org\allbinary\business\init\InitInfo::getInstance_0()->getTestHtmlPath_0());
            $values->add_1(\org\allbinary\business\init\InitInfo::getInstance_0()->getMainPath_0());
            $this->insert_1($values);
        } catch (\Throwable $jxN74097) {
            $jcN74097 = \JR::caught($jxN74097);
            if (($jcN74097 instanceof \java\lang\Exception)) {
                $e = $jcN74097;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this->NAME, $this->METHOD_ADD, $e);
            }
            } else {
                throw $jxN74097;
            }
        }
    }
    public function createTable_0() {
        if (parent::createTable_1($this->tableData)) {
            return (\JR::s($this->tableName) . \JR::s($this->CREATED_SUCCESS));
        } else {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->FAILED_TO_CREATE);
            $stringBuffer->append_1($this->tableData);
            $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP);
            return $stringBuffer->toString_0();
        }
    }
}

\org\allbinary\business\init\InitInfoEntity::jclinit();

