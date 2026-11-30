<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\email;

class NewPasswordEmail extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $abeClientInformation = null;
    public $userInterface = null;
    public $newPassword = null;
    public static $jci_NewPasswordEmail = false;

    public static function jclinit() {
        if (self::$jci_NewPasswordEmail) {
            return;
        }
        self::$jci_NewPasswordEmail = true;
    }

    public function initFields_NewPasswordEmail() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_NewPasswordEmail_3($abeClientInformation, $userInterface, $newPassword) {
        $this->jinit_Object_0();
        $this->initFields_NewPasswordEmail();
        $this->abeClientInformation = $abeClientInformation;
        $this->userInterface = $userInterface;
        $this->newPassword = $newPassword;
        return $this;
    }
    public function process_0() {
        $this->notifyStoreAdmin_0();
        $this->notifyUser_0();
    }
    public function notifyStoreAdmin_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
                $this->logUtil->putF_3('notifyStoreAdmin', $this, 'notifyStoreAdmin');
            }
            $emailSubject = ('New Password For User: ' . \JR::s($this->userInterface->getUserName_0()));
            $emailBody = ('New Password: ' . \JR::s($this->newPassword));
            $basicEmailInfo = (new \org\allbinary\logic\communication\smtp\info\AdminEmailInfo())->jinit_AdminEmailInfo_2($emailSubject, $emailBody);
            $emailInfo = (new \org\allbinary\logic\communication\smtp\info\EmailInfo())->jinit_EmailInfo_1($basicEmailInfo);
            $adminUserEmailEventHandler = \org\allbinary\logic\communication\smtp\event\handler\factory\AdminUserEmailEventHandlerSingletons::getInstance_0()->getInstance_2($this->abeClientInformation, \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::$NEWPASSWORD);
            $adminUserEmailEventHandler->receiveEmailInfo_2(\org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::$NEWPASSWORD, $emailInfo);
        } catch (\Throwable $jxN70755) {
            $jcN70755 = \JR::caught($jxN70755);
            if (($jcN70755 instanceof \java\lang\Exception)) {
                $e = $jcN70755;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'emailAdmin', $e);
            }
            } else {
                throw $jxN70755;
            }
        }
    }
    public function notifyUser_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
                $this->logUtil->putF_3('Email User', $this, 'notifyUser()');
            }
            $subject = 'New Password';
            $body = ('New Password: ' . \JR::s($this->newPassword));
            $basicEmailInfo = (new \org\allbinary\logic\communication\smtp\info\AdminEmailInfo())->jinit_AdminEmailInfo_2($subject, $body);
            $emailInfo = (new \org\allbinary\logic\communication\smtp\info\EmailInfo())->jinit_EmailInfo_1($basicEmailInfo);
            $userEmailEventHandler = \org\allbinary\logic\communication\smtp\event\handler\factory\UserEmailEventHandlerSingletons::getInstance_0()->getInstance_3($this->abeClientInformation, \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::$NEWPASSWORD, $this->userInterface);
            $userEmailEventHandler->receiveEmailInfo_2(\org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::$NEWPASSWORD, $emailInfo);
        } catch (\Throwable $jxN71417) {
            $jcN71417 = \JR::caught($jxN71417);
            if (($jcN71417 instanceof \java\lang\Exception)) {
                $e = $jcN71417;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'notifyUser', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71417;
            }
        }
    }
}

\org\allbinary\logic\communication\smtp\email\NewPasswordEmail::jclinit();

