<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\configuration;

class ContextConfiguration extends \java\lang\Object_ implements \org\allbinary\business\context\configuration\ContextConfigurationInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $emailServerConfigurationInterface = null;
    public static $jci_ContextConfiguration = false;

    public static function jclinit() {
        if (self::$jci_ContextConfiguration) {
            return;
        }
        self::$jci_ContextConfiguration = true;
    }

    public function initFields_ContextConfiguration() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_ContextConfiguration_0() {
        $this->jinit_Object_0();
        $this->initFields_ContextConfiguration();
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'ContextConfiguration');
        $this->setEmailServerConfigurationInterface_1((new \org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfiguration())->jinit_EmailServerConfiguration_0());
        return $this;
    }
    public function jinit_ContextConfiguration_1($hashMap) {
        $this->jinit_Object_0();
        $this->initFields_ContextConfiguration();
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'ContextConfiguration(HashMap)');
        $this->setEmailServerConfigurationInterface_1((new \org\allbinary\logic\communication\smtp\configuration\server\EmailServerConfiguration())->jinit_EmailServerConfiguration_1($hashMap));
        return $this;
    }
    public function getEmailServerConfigurationInterface_0() {
        return $this->emailServerConfigurationInterface;
    }
    public function setEmailServerConfigurationInterface_1($emailServerConfigurationInterface) {
        $this->emailServerConfigurationInterface = $emailServerConfigurationInterface;
    }
}

\org\allbinary\business\context\configuration\ContextConfiguration::jclinit();

