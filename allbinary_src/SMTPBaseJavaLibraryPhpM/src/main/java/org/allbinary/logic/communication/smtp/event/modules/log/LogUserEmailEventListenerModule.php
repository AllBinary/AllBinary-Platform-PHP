<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\event\modules\log;

class LogUserEmailEventListenerModule extends \java\lang\Object_ implements \org\allbinary\logic\communication\smtp\event\UserEmailEventListenerInterface {
    public $logUtil = null;
    public static $jci_LogUserEmailEventListenerModule = false;

    public static function jclinit() {
        if (self::$jci_LogUserEmailEventListenerModule) {
            return;
        }
        self::$jci_LogUserEmailEventListenerModule = true;
    }

    public function initFields_LogUserEmailEventListenerModule() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_LogUserEmailEventListenerModule_0() {
        $this->jinit_Object_0();
        $this->initFields_LogUserEmailEventListenerModule();
        return $this;
    }
    public function onEmailSendRequest_1($userEmailInfoEvent) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $message = ("Logging EmailEvent - Temporary Listener for debugging.\n\n" . \JR::s($userEmailInfoEvent->toString_0()));
            $this->logUtil->putF_3($message, $this, 'onEmailSendRequest');
        }
    }
}

\org\allbinary\logic\communication\smtp\event\modules\log\LogUserEmailEventListenerModule::jclinit();

