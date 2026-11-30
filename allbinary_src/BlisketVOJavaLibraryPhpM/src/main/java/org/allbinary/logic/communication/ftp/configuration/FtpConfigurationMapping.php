<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\ftp\configuration;

class FtpConfigurationMapping extends \java\lang\Object_ implements \org\allbinary\data\tables\TableMappingInterface {
    public $ftpConfigurationInterface = null;
    public static $jci_FtpConfigurationMapping = false;

    public static function jclinit() {
        if (self::$jci_FtpConfigurationMapping) {
            return;
        }
        self::$jci_FtpConfigurationMapping = true;
    }

    public function initFields_FtpConfigurationMapping() {
        return $this;
    }
    public function jinit_FtpConfigurationMapping_1($ftpConfigurationInterface) {
        $this->jinit_Object_0();
        $this->initFields_FtpConfigurationMapping();
        $this->ftpConfigurationInterface = $ftpConfigurationInterface;
        return $this;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$SERVER, $this->ftpConfigurationInterface->getServer_0());
        $hashMap->put_2(\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$USERNAME, $this->ftpConfigurationInterface->getUserName_0());
        $hashMap->put_2(\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$PASSWORD, $this->ftpConfigurationInterface->getPassword_0());
        $hashMap->put_2(\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$PATH, $this->ftpConfigurationInterface->getPath_0());
        return $hashMap;
    }
    public function getKey_0() {
        return \org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$NAME;
    }
    public function toVector_0() {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $vector->add_1($this->ftpConfigurationInterface->getServer_0());
        $vector->add_1($this->ftpConfigurationInterface->getUserName_0());
        $vector->add_1($this->ftpConfigurationInterface->getPassword_0());
        $vector->add_1($this->ftpConfigurationInterface->getPath_0());
        return $vector;
    }
}

\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationMapping::jclinit();

