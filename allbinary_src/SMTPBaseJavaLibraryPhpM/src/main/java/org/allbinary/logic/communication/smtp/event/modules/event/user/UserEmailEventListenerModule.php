<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\event\modules\event\user;

class UserEmailEventListenerModule extends \java\lang\Object_ implements \org\allbinary\logic\communication\smtp\event\UserEmailEventListenerInterface {
    public $logUtil = null;
    public $userInterface = null;
    public static $jci_UserEmailEventListenerModule = false;

    public static function jclinit() {
        if (self::$jci_UserEmailEventListenerModule) {
            return;
        }
        self::$jci_UserEmailEventListenerModule = true;
    }

    public function initFields_UserEmailEventListenerModule() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_UserEmailEventListenerModule_1($userInterface) {
        $this->jinit_Object_0();
        $this->initFields_UserEmailEventListenerModule();
        $this->userInterface = $userInterface;
        return $this;
    }
    public function onEmailSendFailure_1($emailEvent) {
        $to = $this->userInterface->getSecondaryEmail_0();
        $email = (new \org\allbinary\logic\communication\smtp\BasicEmail())->jinit_BasicEmail_2($emailEvent->getEmailInfo_0(), $to);
        \org\allbinary\logic\communication\smtp\queue\EmailQueueFactory::getInstance_0()->offer_1($email->getEmail_0());
    }
    public function onEmailSendRequest_1($emailEvent) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $this->logUtil->putF_3(('Add Email To Que For Sending: ' . \JR::s($emailEvent->toString_0())), $this, 'onEmailSendRequest');
        }
        $to = $this->userInterface->getMainEmail_0();
        $email = (new \org\allbinary\logic\communication\smtp\BasicEmail())->jinit_BasicEmail_2($emailEvent->getEmailInfo_0(), $to);
        \org\allbinary\logic\communication\smtp\queue\EmailQueueFactory::getInstance_0()->offer_1($email->getEmail_0());
    }
}

\org\allbinary\logic\communication\smtp\event\modules\event\user\UserEmailEventListenerModule::jclinit();

