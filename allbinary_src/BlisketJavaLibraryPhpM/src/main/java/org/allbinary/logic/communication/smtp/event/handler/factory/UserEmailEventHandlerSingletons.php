<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\event\handler\factory;

class UserEmailEventHandlerSingletons extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $userEmailEventHandlerHashMap = null;
    public static $jci_UserEmailEventHandlerSingletons = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_UserEmailEventHandlerSingletons) {
            return;
        }
        self::$jci_UserEmailEventHandlerSingletons = true;
        self::$instance = (new \org\allbinary\logic\communication\smtp\event\handler\factory\UserEmailEventHandlerSingletons())->jinit_UserEmailEventHandlerSingletons_0();
    }

    public function initFields_UserEmailEventHandlerSingletons() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->userEmailEventHandlerHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_UserEmailEventHandlerSingletons_0() {
        $this->jinit_Object_0();
        $this->initFields_UserEmailEventHandlerSingletons();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function getInstance_3($abeClientInformation, $userEmailEventNameData, $userInterface) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->GET_INSTANCE);
        }
        $userEmailEventHandler = $this->userEmailEventHandlerHashMap->get_1($userEmailEventNameData);
        if (($userEmailEventHandler === null)) {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
                $this->logUtil->putF_3('Creating New Named UserEmailEventHandler', $this, $this->commonStrings->GET_INSTANCE);
            }
            $newUserEmailEventHandler = (new \org\allbinary\logic\communication\smtp\event\handler\UserEmailEventHandler())->jinit_UserEmailEventHandler_0();
            $vector = \org\allbinary\logic\communication\smtp\event\handler\EmailEventHandlerUtil::getUserEmailEventListenerVector_3($abeClientInformation, $userEmailEventNameData, $userInterface);
            $newUserEmailEventHandler->addListener_1($vector);
            $newUserEmailEventHandler->addListener_1((new \org\allbinary\logic\communication\smtp\event\modules\log\LogUserEmailEventListenerModule())->jinit_LogUserEmailEventListenerModule_0());
            $this->userEmailEventHandlerHashMap->put_2($userEmailEventNameData, $newUserEmailEventHandler);
            return $newUserEmailEventHandler;
        } else {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
                $this->logUtil->putF_3('Returning existing UserEmailEventHandler', $this, $this->commonStrings->GET_INSTANCE);
            }
            return $userEmailEventHandler;
        }
    }
}

\org\allbinary\logic\communication\smtp\event\handler\factory\UserEmailEventHandlerSingletons::jclinit();

