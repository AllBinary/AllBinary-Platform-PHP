<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\event\handler;

class EmailEventHandlerUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_EmailEventHandlerUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_EmailEventHandlerUtil) {
            return;
        }
        self::$jci_EmailEventHandlerUtil = true;
        self::$instance = (new \org\allbinary\logic\communication\smtp\event\handler\EmailEventHandlerUtil())->jinit_EmailEventHandlerUtil_0();
    }

    public function initFields_EmailEventHandlerUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_EmailEventHandlerUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_EmailEventHandlerUtil();
        return $this;
    }
    public function getEventHandler_3($abeClientInformation, $userEmailEventNameData, $userVector) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Returning UserEmailEventHandler for ');
            $stringBuffer->appendint_1($userVector->size_0());
            $stringBuffer->append_1(' users.');
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'getEventHandler');
        }
        $userEmailEventHandler = (new \org\allbinary\logic\communication\smtp\event\handler\UserEmailEventHandler())->jinit_UserEmailEventHandler_0();
        $userEmailEventHandler->addListener_1((new \org\allbinary\logic\communication\smtp\event\modules\log\LogUserEmailEventListenerModule())->jinit_LogUserEmailEventListenerModule_0());
        $size = $userVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $userInterface = $userVector->get_1($index);
            $vector = \org\allbinary\logic\communication\smtp\event\handler\EmailEventHandlerUtil::getUserEmailEventListenerVector_3($abeClientInformation, $userEmailEventNameData, $userInterface);
            $userEmailEventHandler->addListener_1($vector);
        }
        return $userEmailEventHandler;
    }
    public static function getUserEmailEventListenerVector_3($abeClientInformation, $userEmailEventNameData, $userInterface) {
        $userConfigurationInterface = $userInterface->getUserConfigurationInterface_0();
        $userEmailConfigurationInterface = $userConfigurationInterface->getUserEmailConfigurationInterface_0();
        $userEmailEventsConfigurationInterface = $userEmailConfigurationInterface->getUserEmailEventsConfigurationInterface_0();
        $userEmailEventListenerInterface = $userEmailEventsConfigurationInterface->getEventListener_3($abeClientInformation, $userEmailEventNameData, $userInterface);
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $vector->add_1($userEmailEventListenerInterface);
        return $vector;
    }
}

\org\allbinary\logic\communication\smtp\event\handler\EmailEventHandlerUtil::jclinit();

