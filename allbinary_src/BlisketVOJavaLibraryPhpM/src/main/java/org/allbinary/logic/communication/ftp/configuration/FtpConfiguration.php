<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\ftp\configuration;

class FtpConfiguration extends \java\lang\Object_ implements \org\allbinary\logic\communication\ftp\configuration\FtpConfigurationInterface {
    public $ftpServer = null;
    public $ftpPath = null;
    public $ftpUserName = null;
    public $ftpPassword = null;
    public static $jci_FtpConfiguration = false;

    public static function jclinit() {
        if (self::$jci_FtpConfiguration) {
            return;
        }
        self::$jci_FtpConfiguration = true;
    }

    public function initFields_FtpConfiguration() {
        return $this;
    }
    public function jinit_FtpConfiguration_0() {
        $this->jinit_Object_0();
        $this->initFields_FtpConfiguration();
        return $this;
    }
    public function jinit_FtpConfiguration_1($hashMap) {
        $this->jinit_Object_0();
        $this->initFields_FtpConfiguration();
        $this->ftpServer = $hashMap->get_1(\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$SERVER);
        $this->ftpPath = $hashMap->get_1(\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$PATH);
        $this->ftpUserName = $hashMap->get_1(\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$USERNAME);
        $this->ftpPassword = $hashMap->get_1(\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::$PASSWORD);
        return $this;
    }
    public function getServer_0() {
        return $this->ftpServer;
    }
    public function getPath_0() {
        return $this->ftpPath;
    }
    public function getUserName_0() {
        return $this->ftpUserName;
    }
    public function getPassword_0() {
        return $this->ftpPassword;
    }
    public function setServer_1($value) {
        $this->ftpServer = $value;
    }
    public function setPath_1($value) {
        $this->ftpPath = $value;
    }
    public function setUserName_1($value) {
        $this->ftpUserName = $value;
    }
    public function setPassword_1($value) {
        $this->ftpPassword = $value;
    }
}

\org\allbinary\logic\communication\ftp\configuration\FtpConfiguration::jclinit();

