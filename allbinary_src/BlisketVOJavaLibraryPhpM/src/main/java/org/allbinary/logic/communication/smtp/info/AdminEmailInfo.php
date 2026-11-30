<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\info;

class AdminEmailInfo extends \org\allbinary\logic\communication\smtp\info\BasicEmailInfo {
    public $logUtil = null;
    public static $jci_AdminEmailInfo = false;

    public static function jclinit() {
        if (self::$jci_AdminEmailInfo) {
            return;
        }
        self::$jci_AdminEmailInfo = true;
    }

    public function initFields_AdminEmailInfo() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AdminEmailInfo_2($subject, $textBody) {
        $this->jinit_BasicEmailInfo_2($subject, $textBody);
        $this->initFields_AdminEmailInfo();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->START, $this, $commonStrings->CONSTRUCTOR);
        }
        $this->init_0();
        return $this;
    }
    public function init_0() {
        $adminConfigurationInterface = (new \org\allbinary\business\user\modules\admin\configuration\AdminConfiguration())->jinit_AdminConfiguration_0();
        $contextConfigurationInterface = $adminConfigurationInterface->getContextConfigurationInterface_0();
        $emailServerConfigurationInterface = $contextConfigurationInterface->getEmailServerConfigurationInterface_0();
        $this->setEmailServerConfigurationInterface_1($emailServerConfigurationInterface);
    }
}

\org\allbinary\logic\communication\smtp\info\AdminEmailInfo::jclinit();

