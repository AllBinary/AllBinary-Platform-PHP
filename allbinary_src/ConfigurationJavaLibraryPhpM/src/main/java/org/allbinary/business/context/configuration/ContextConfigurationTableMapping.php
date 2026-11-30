<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\configuration;

class ContextConfigurationTableMapping extends \java\lang\Object_ implements \org\allbinary\data\tables\TableMappingInterface {
    public $contextConfigurationInterface = null;
    public static $jci_ContextConfigurationTableMapping = false;

    public static function jclinit() {
        if (self::$jci_ContextConfigurationTableMapping) {
            return;
        }
        self::$jci_ContextConfigurationTableMapping = true;
    }

    public function initFields_ContextConfigurationTableMapping() {
        return $this;
    }
    public function jinit_ContextConfigurationTableMapping_1($contextConfigurationInterface) {
        $this->jinit_Object_0();
        $this->initFields_ContextConfigurationTableMapping();
        $this->contextConfigurationInterface = $contextConfigurationInterface;
        return $this;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        return $hashMap;
    }
    public function getKey_0() {
        return \org\allbinary\business\context\configuration\ContextConfigurationData::getInstance_0()->NAME;
    }
    public function toVector_0() {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $vector;
    }
}

\org\allbinary\business\context\configuration\ContextConfigurationTableMapping::jclinit();

