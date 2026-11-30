<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\ftp\configuration;

class FtpConfigurationData extends \java\lang\Object_ {
    public static $jci_FtpConfigurationData = false;
    public static $NAME = 'FTP_NAME';
    public static $SERVER = 'FTP_SERVER';
    public static $PATH = 'FTP_PATH';
    public static $USERNAME = 'FTP_USERNAME';
    public static $PASSWORD = 'FTP_PASSWORD';

    public static function jclinit() {
        if (self::$jci_FtpConfigurationData) {
            return;
        }
        self::$jci_FtpConfigurationData = true;
    }

    public function initFields_FtpConfigurationData() {
        return $this;
    }
    public function jinit_FtpConfigurationData_0() {
        $this->jinit_Object_0();
        $this->initFields_FtpConfigurationData();
        return $this;
    }
}

\org\allbinary\logic\communication\ftp\configuration\FtpConfigurationData::jclinit();

