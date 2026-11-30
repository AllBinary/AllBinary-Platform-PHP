<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\configuration\user\event;

class UserEmailEventsConfiguration extends \java\lang\Object_ implements \org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventsConfigurationInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $emailEventHashMap = null;
    public static $jci_UserEmailEventsConfiguration = false;

    public static function jclinit() {
        if (self::$jci_UserEmailEventsConfiguration) {
            return;
        }
        self::$jci_UserEmailEventsConfiguration = true;
    }

    public function initFields_UserEmailEventsConfiguration() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_UserEmailEventsConfiguration_0() {
        $this->jinit_Object_0();
        $this->initFields_UserEmailEventsConfiguration();
        $this->init_0();
        return $this;
    }
    public function jinit_UserEmailEventsConfiguration_1($hashMap) {
        $this->jinit_Object_0();
        $this->initFields_UserEmailEventsConfiguration();
        $this->init_0();
        return $this;
    }
    public function init_0() {
        $this->emailEventHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $this->logUtil->putF_3($this->commonStrings->CONSTRUCTOR, $this, ' Constructor');
        }
    }
    public function getEventConfigurationHashMap_0() {
        return $this->emailEventHashMap;
    }
    public function addUserEmailEventConfiguration_1($userEmailEventConfigurationInterface) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $this->logUtil->putF_3(('Adding: ' . \JR::s($userEmailEventConfigurationInterface->log_0())), $this, 'addUserEmailEventConfiguration');
        }
        $this->emailEventHashMap->put_2($userEmailEventConfigurationInterface->getName_0(), $userEmailEventConfigurationInterface);
    }
    public function getEventListener_3($abeClientInformation, $userEmailEventNameData, $userInterface) {
        $userEmailEventConfigurationInterface = $this->emailEventHashMap->get_1($userEmailEventNameData->toString_0());
        return \org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventListenerFactory::getInstance_3($abeClientInformation, $userEmailEventConfigurationInterface, $userInterface);
    }
}

\org\allbinary\logic\communication\smtp\configuration\user\event\UserEmailEventsConfiguration::jclinit();

