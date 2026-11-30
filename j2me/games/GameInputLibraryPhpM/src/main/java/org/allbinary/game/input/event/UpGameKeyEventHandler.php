<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\event;

class UpGameKeyEventHandler extends \org\allbinary\game\input\event\UpGameKeyEventHandlerBase {
    public $playerInputIdFactory = null;
    public static $jci_UpGameKeyEventHandler = false;
    public static $instance = null;
    public static $instanceArray = null;

    public static function jclinit() {
        if (self::$jci_UpGameKeyEventHandler) {
            return;
        }
        self::$jci_UpGameKeyEventHandler = true;
        self::$instance = (new \org\allbinary\game\input\event\UpGameKeyEventHandler())->jinit_UpGameKeyEventHandler_0();
        self::$instanceArray = \JR::arr([(new \org\allbinary\game\input\event\UpGameKeyEventHandlerBase())->jinit_UpGameKeyEventHandlerBase_0(), (new \org\allbinary\game\input\event\UpGameKeyEventHandlerBase())->jinit_UpGameKeyEventHandlerBase_0(), (new \org\allbinary\game\input\event\UpGameKeyEventHandlerBase())->jinit_UpGameKeyEventHandlerBase_0(), (new \org\allbinary\game\input\event\UpGameKeyEventHandlerBase())->jinit_UpGameKeyEventHandlerBase_0(), (new \org\allbinary\game\input\event\UpGameKeyEventHandlerBase())->jinit_UpGameKeyEventHandlerBase_0(), (new \org\allbinary\game\input\event\UpGameKeyEventHandlerBase())->jinit_UpGameKeyEventHandlerBase_0()]);
    }

    public function initFields_UpGameKeyEventHandler() {
        $this->playerInputIdFactory = \org\allbinary\game\input\LocalPlayerInputIdFactory::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getInstanceForDevice_1($deviceId) {
        $playerInputId = $this->playerInputIdFactory->getPlayerForDevice_1($deviceId);
        return self::$instanceArray[$playerInputId];
    }
    public function getInstanceForPlayer_1($playerInputId) {
        return self::$instanceArray[$playerInputId];
    }
    public function jinit_UpGameKeyEventHandler_0() {
        $this->jinit_UpGameKeyEventHandlerBase_0();
        $this->initFields_UpGameKeyEventHandler();
        return $this;
    }
    public function removeAllListeners_0() {
        parent::removeAllListeners_0();
        $index = \JR::i32(\count(self::$instanceArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            self::$instanceArray[$index]->removeAllListeners_0();
        }
    }
    public function removeListenerSingleThreaded_1($eventListenerInterface) {
        parent::removeListenerSingleThreaded_1($eventListenerInterface);
        $index = \JR::i32(\count(self::$instanceArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            self::$instanceArray[$index]->removeListenerSingleThreaded_1($eventListenerInterface);
        }
    }
    public function removeListener_1($eventListenerInterface) {
        parent::removeListener_1($eventListenerInterface);
        $index = \JR::i32(\count(self::$instanceArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            self::$instanceArray[$index]->removeListener_1($eventListenerInterface);
        }
    }
}

\org\allbinary\game\input\event\UpGameKeyEventHandler::jclinit();

