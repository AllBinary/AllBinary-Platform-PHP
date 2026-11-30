<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\info;

class StoreEmailInfo extends \org\allbinary\logic\communication\smtp\info\BasicEmailInfo {
    public $logUtil = null;
    public $storeFrontInterface = null;
    public static $jci_StoreEmailInfo = false;

    public static function jclinit() {
        if (self::$jci_StoreEmailInfo) {
            return;
        }
        self::$jci_StoreEmailInfo = true;
    }

    public function initFields_StoreEmailInfo() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StoreEmailInfo_3($storeFrontInterface, $subject, $textBody) {
        $this->jinit_BasicEmailInfo_2($subject, $textBody);
        $this->initFields_StoreEmailInfo();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->START, $this, $commonStrings->CONSTRUCTOR);
        }
        $this->storeFrontInterface = $storeFrontInterface;
        $this->init_0();
        return $this;
    }
    public function init_0() {
        $contextConfigurationInterface = $this->storeFrontInterface->getContextConfigurationInterface_0();
        $emailServerConfigurationInterface = $contextConfigurationInterface->getEmailServerConfigurationInterface_0();
        $this->setEmailServerConfigurationInterface_1($emailServerConfigurationInterface);
    }
}

\org\allbinary\logic\communication\smtp\info\StoreEmailInfo::jclinit();

