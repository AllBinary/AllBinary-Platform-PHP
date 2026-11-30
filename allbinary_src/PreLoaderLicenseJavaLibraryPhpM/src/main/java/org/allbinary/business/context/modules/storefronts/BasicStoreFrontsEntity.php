<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefronts;

class BasicStoreFrontsEntity extends \org\allbinary\business\init\InitSql {
    public $logUtil = null;
    public $tableName = null;
    public static $jci_BasicStoreFrontsEntity = false;

    public static function jclinit() {
        if (self::$jci_BasicStoreFrontsEntity) {
            return;
        }
        self::$jci_BasicStoreFrontsEntity = true;
    }

    public function initFields_BasicStoreFrontsEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tableName = 'storefronts';
        return $this;
    }
    public function jinit_BasicStoreFrontsEntity_0() {
        $this->jinit_InitSql_1((new \org\allbinary\business\init\db\UserDbInitInfo())->jinit_UserDbInitInfo_0());
        $this->initFields_BasicStoreFrontsEntity();
        $this->setTable_1($this->tableName);
        return $this;
    }
    public function getStoreFrontInterface_1($name) {
        $keysAndValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $keysAndValues->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $name);
        $storeHashMap = parent::getRow_1($keysAndValues);
        if (($storeHashMap === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such Store: ' . \JR::s($name))));
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->FACTORYERROR)) {
            $this->logUtil->putF_3(('StoreFront: ' . \JR::s($storeHashMap->toString_0())), $this, 'getStore()');
        }
        return (new \org\allbinary\business\context\modules\storefronts\BasicStoreFront())->jinit_BasicStoreFront_1($storeHashMap);
    }
}

\org\allbinary\business\context\modules\storefronts\BasicStoreFrontsEntity::jclinit();

