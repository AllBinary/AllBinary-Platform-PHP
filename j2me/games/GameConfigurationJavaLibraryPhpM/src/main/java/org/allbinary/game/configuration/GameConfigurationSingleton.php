<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration;

class GameConfigurationSingleton extends \java\lang\Object_ {
    public $list = null;
    public $hashtable = null;
    public static $jci_GameConfigurationSingleton = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_GameConfigurationSingleton) {
            return;
        }
        self::$jci_GameConfigurationSingleton = true;
        self::$SINGLETON = (new \org\allbinary\game\configuration\GameConfigurationSingleton())->jinit_GameConfigurationSingleton_0();
    }

    public function initFields_GameConfigurationSingleton() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_GameConfigurationSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_GameConfigurationSingleton();
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        return $this;
    }
    public function getInstanceByName_1($name) {
        return $this->hashtable->get_1($name);
    }
    public function getOptionsBasicArrayList_0() {
        return $this->list;
    }
    public function add_1($gameConfiguration) {
        $this->list->add_1($gameConfiguration);
    }
    public function getHashtable_0() {
        return $this->hashtable;
    }
}

\org\allbinary\game\configuration\GameConfigurationSingleton::jclinit();

