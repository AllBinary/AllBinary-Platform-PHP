<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\motion\action;

class GameKeyCompleteMotionGestureInputEventFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $eventList = null;
    public static $jci_GameKeyCompleteMotionGestureInputEventFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_GameKeyCompleteMotionGestureInputEventFactory) {
            return;
        }
        self::$jci_GameKeyCompleteMotionGestureInputEventFactory = true;
        self::$SINGLETON = (new \org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEventFactory())->jinit_GameKeyCompleteMotionGestureInputEventFactory_0();
    }

    public function initFields_GameKeyCompleteMotionGestureInputEventFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->eventList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_GameKeyCompleteMotionGestureInputEventFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameKeyCompleteMotionGestureInputEventFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function add_1($gameKeyCompleteMotionGestureInputEvent) {
        $this->eventList->add_1($gameKeyCompleteMotionGestureInputEvent);
    }
    public function updateAll_0() {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL)->appendint_1($this->eventList->size_0())->toString_0(), $this, 'updateAll');
        $index = \JR::i32($this->eventList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $gameKeyCompleteMotionGestureInputEvent = $this->eventList->objectArray[$index];
            $gameKeyCompleteMotionGestureInputEvent->update_0();
        }
    }
}

\org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEventFactory::jclinit();

