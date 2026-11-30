<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\event;

class GameKeyEventHandler extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $pressGameKeyEventHandler = null;
    public $upGameKeyEventHandler = null;
    public $downGameKeyEventHandler = null;
    public static $jci_GameKeyEventHandler = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameKeyEventHandler) {
            return;
        }
        self::$jci_GameKeyEventHandler = true;
        self::$instance = (new \org\allbinary\game\input\event\GameKeyEventHandler())->jinit_GameKeyEventHandler_0();
    }

    public function initFields_GameKeyEventHandler() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->pressGameKeyEventHandler = \org\allbinary\game\input\event\PressGameKeyEventHandler::getInstance_0();
        $this->upGameKeyEventHandler = \org\allbinary\game\input\event\UpGameKeyEventHandler::getInstance_0();
        $this->downGameKeyEventHandler = \org\allbinary\game\input\event\DownGameKeyEventHandler::getInstance_0();
        return $this;
    }

    public function jinit_GameKeyEventHandler_0() {
        $this->jinit_Object_0();
        $this->initFields_GameKeyEventHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function removeAllListeners_0() {
        $this->pressGameKeyEventHandler->removeAllListeners_0();
        $this->upGameKeyEventHandler->removeAllListeners_0();
        $this->downGameKeyEventHandler->removeAllListeners_0();
    }
    public function addListenerForPlayer_2($eventListenerInterface, $playerInputId) {
        $this->logUtil->putF_3($eventListenerInterface->toString_0(), $this, $this->commonStrings->ADD_LISTENER);
        $this->pressGameKeyEventHandler->addListenerSingleThreaded_1($eventListenerInterface);
        $this->upGameKeyEventHandler->getInstanceForPlayer_1($playerInputId)->addListenerSingleThreaded_1($eventListenerInterface);
        $this->downGameKeyEventHandler->getInstanceForPlayer_1($playerInputId)->addListenerSingleThreaded_1($eventListenerInterface);
    }
    public function addListener_1($eventListenerInterface) {
        $this->logUtil->putF_3($eventListenerInterface->toString_0(), $this, $this->commonStrings->ADD_LISTENER);
        $this->pressGameKeyEventHandler->addListenerSingleThreaded_1($eventListenerInterface);
        $this->upGameKeyEventHandler->addListenerSingleThreaded_1($eventListenerInterface);
        $this->downGameKeyEventHandler->addListenerSingleThreaded_1($eventListenerInterface);
    }
    public function removeListener_1($eventListenerInterface) {
        $this->logUtil->putF_3($eventListenerInterface->toString_0(), $this, $this->commonStrings->REMOVE_LISTENER);
        $this->pressGameKeyEventHandler->removeListenerSingleThreaded_1($eventListenerInterface);
        $this->upGameKeyEventHandler->removeListenerSingleThreaded_1($eventListenerInterface);
        $this->downGameKeyEventHandler->removeListenerSingleThreaded_1($eventListenerInterface);
    }
}

\org\allbinary\game\input\event\GameKeyEventHandler::jclinit();

