<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasicTextEmailHelper extends \admin\taghelpers\TagHelper {
    public $abeClientInformation = null;
    public $hashMap = null;
    public $pageContext = null;
    public static $jci_BasicTextEmailHelper = false;

    public static function jclinit() {
        if (self::$jci_BasicTextEmailHelper) {
            return;
        }
        self::$jci_BasicTextEmailHelper = true;
    }

    public function initFields_BasicTextEmailHelper() {
        $this->abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        return $this;
    }
    public function jinit_BasicTextEmailHelper_2($hashMap, $pageContext) {
        $this->jinit_TagHelper_0();
        $this->initFields_BasicTextEmailHelper();
        $this->pageContext = $pageContext;
        $this->hashMap = $hashMap;
        return $this;
    }
    public function send_0() {
        $adminEmailSubject = $this->hashMap->get_1('Subject');
        $adminEmailTextBody = $this->hashMap->get_1('Body');
        $adminBasicEmailInfo = (new \org\allbinary\logic\communication\smtp\info\AdminEmailInfo())->jinit_AdminEmailInfo_2($adminEmailSubject, $adminEmailTextBody);
        $adminEmailInfo = (new \org\allbinary\logic\communication\smtp\info\EmailInfo())->jinit_EmailInfo_1($adminBasicEmailInfo);
        $adminUserEmailEventHandler = \org\allbinary\logic\communication\smtp\event\handler\factory\AdminUserEmailEventHandlerSingletons::getInstance_0()->getInstance_2($this->abeClientInformation, \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::$INSTALLER);
        $adminUserEmailEventHandler->receiveEmailInfo_2(\org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::$INSTALLER, $adminEmailInfo);
    }
}

\admin\taghelpers\BasicTextEmailHelper::jclinit();

