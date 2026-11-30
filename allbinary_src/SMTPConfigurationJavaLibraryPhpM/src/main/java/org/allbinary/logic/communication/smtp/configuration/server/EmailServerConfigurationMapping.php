<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\configuration\server;

class EmailServerConfigurationMapping extends \java\lang\Object_ implements \org\allbinary\data\tables\TableMappingInterface {
    public $emailServerConfigurationInterface = null;
    public static $jci_EmailServerConfigurationMapping = false;

    public static function jclinit() {
        if (self::$jci_EmailServerConfigurationMapping) {
            return;
        }
        self::$jci_EmailServerConfigurationMapping = true;
    }

    public function initFields_EmailServerConfigurationMapping() {
        return $this;
    }
    public function jinit_EmailServerConfigurationMapping_1($emailServerConfigurationInterface) {
        $this->jinit_Object_0();
        $this->initFields_EmailServerConfigurationMapping();
        $this->emailServerConfigurationInterface = $emailServerConfigurationInterface;
        return $this;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfigurationData::$SERVER, $this->emailServerConfigurationInterface->getSmtpServer_0());
        $hashMap->put_2(\org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfigurationData::$ACCOUNT, $this->emailServerConfigurationInterface->getAccountName_0());
        $hashMap->put_2(\org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfigurationData::$PASSWORD, $this->emailServerConfigurationInterface->getPassword_0());
        return $hashMap;
    }
    public function getKey_0() {
        return \org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfigurationData::$NAME;
    }
    public function toVector_0() {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $vector->add_1($this->emailServerConfigurationInterface->getSmtpServer_0());
        return $vector;
    }
}

\org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfigurationMapping::jclinit();

