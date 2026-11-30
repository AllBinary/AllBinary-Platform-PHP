<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\configuration\server;

class EmailServerConfiguration extends \java\lang\Object_ implements \org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfigurationInterface {
    public $logUtil = null;
    public $accountName = null;
    public $password = null;
    public $smtpServer = null;
    public static $jci_EmailServerConfiguration = false;

    public static function jclinit() {
        if (self::$jci_EmailServerConfiguration) {
            return;
        }
        self::$jci_EmailServerConfiguration = true;
    }

    public function initFields_EmailServerConfiguration() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_EmailServerConfiguration_0() {
        $this->jinit_Object_0();
        $this->initFields_EmailServerConfiguration();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->START, $this, $commonStrings->CONSTRUCTOR);
        }
        $this->setSmtpServer_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        return $this;
    }
    public function jinit_EmailServerConfiguration_1($hashMap) {
        $this->jinit_Object_0();
        $this->initFields_EmailServerConfiguration();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->START, $this, 'EmailServerConfiguration(HashMap)');
        }
        $this->setAccountName_1($hashMap->get_1(\org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfigurationData::$ACCOUNT));
        $this->setPassword_1($hashMap->get_1(\org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfigurationData::$PASSWORD));
        $this->setSmtpServer_1($hashMap->get_1(\org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfigurationData::$SERVER));
        $this->log_0();
        return $this;
    }
    public function jinit_EmailServerConfiguration_3($account, $password, $server) {
        $this->jinit_Object_0();
        $this->initFields_EmailServerConfiguration();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->START, $this, 'EmailServerConfiguration(HashMap)');
        }
        $this->setAccountName_1($account);
        $this->setPassword_1($password);
        $this->setSmtpServer_1($server);
        $this->log_0();
        return $this;
    }
    public function setSmtpServer_1($value) {
        $this->smtpServer = $value;
    }
    public function getSmtpServer_0() {
        return $this->smtpServer;
    }
    public function getAccountName_0() {
        return $this->accountName;
    }
    public function setAccountName_1($accountName) {
        $this->accountName = $accountName;
    }
    public function getPassword_0() {
        return $this->password;
    }
    public function setPassword_1($password) {
        $this->password = $password;
    }
    public function log_0() {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $this->logUtil->putF_3($this->toString_0(), $this, 'EmailServerConfiguration');
        }
    }
    public function toString_0() {
        return (((((("Email Server Configuration:\n" . "Smtp Server: \n") . \JR::str($this->getSmtpServer_0())) . "\nAccount Name: ") . \JR::str($this->getAccountName_0())) . "\nPassword: ") . \JR::str($this->getPassword_0()));
    }
}

\org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfiguration::jclinit();

