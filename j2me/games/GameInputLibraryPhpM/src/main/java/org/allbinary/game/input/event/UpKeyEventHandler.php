<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\event;

class UpKeyEventHandler extends \org\allbinary\game\input\event\UpKeyEventHandlerBase {
    public $playerInputIdFactory = null;
    public static $jci_UpKeyEventHandler = false;
    public static $instance = null;
    public static $instanceArray = null;

    public static function jclinit() {
        if (self::$jci_UpKeyEventHandler) {
            return;
        }
        self::$jci_UpKeyEventHandler = true;
        self::$instance = (new \org\allbinary\game\input\event\UpKeyEventHandler())->jinit_UpKeyEventHandler_0();
        self::$instanceArray = \JR::arr([(new \org\allbinary\game\input\event\UpKeyEventHandlerBase())->jinit_UpKeyEventHandlerBase_0(), (new \org\allbinary\game\input\event\UpKeyEventHandlerBase())->jinit_UpKeyEventHandlerBase_0(), (new \org\allbinary\game\input\event\UpKeyEventHandlerBase())->jinit_UpKeyEventHandlerBase_0(), (new \org\allbinary\game\input\event\UpKeyEventHandlerBase())->jinit_UpKeyEventHandlerBase_0(), (new \org\allbinary\game\input\event\UpKeyEventHandlerBase())->jinit_UpKeyEventHandlerBase_0(), (new \org\allbinary\game\input\event\UpKeyEventHandlerBase())->jinit_UpKeyEventHandlerBase_0()]);
    }

    public function initFields_UpKeyEventHandler() {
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
    public function jinit_UpKeyEventHandler_0() {
        $this->jinit_UpKeyEventHandlerBase_0();
        $this->initFields_UpKeyEventHandler();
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

\org\allbinary\game\input\event\UpKeyEventHandler::jclinit();

