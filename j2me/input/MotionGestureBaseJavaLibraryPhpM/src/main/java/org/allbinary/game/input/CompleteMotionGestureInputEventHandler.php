<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class CompleteMotionGestureInputEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $list = null;
    public static $jci_CompleteMotionGestureInputEventHandler = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_CompleteMotionGestureInputEventHandler) {
            return;
        }
        self::$jci_CompleteMotionGestureInputEventHandler = true;
        self::$SINGLETON = (new \org\allbinary\game\input\CompleteMotionGestureInputEventHandler())->jinit_CompleteMotionGestureInputEventHandler_0();
    }

    public function initFields_CompleteMotionGestureInputEventHandler() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_CompleteMotionGestureInputEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_CompleteMotionGestureInputEventHandler();
        return $this;
    }
    public function addListener_1($completeMotionGestureInputEventListener) {
        if ((!$this->list->contains_1($completeMotionGestureInputEventListener))) {
            $this->list->add_1($completeMotionGestureInputEventListener);
        }
    }
    public function removeAllListeners_0() {
        $this->list->clear_0();
        parent::removeAllListeners_0();
    }
    public function removeListener_1($eventListenerInterface) {
        $this->list->remove_1($eventListenerInterface);
        parent::removeListener_1($eventListenerInterface);
    }
    public function fireEvent_1($eventObject) {
        $index = $this->list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            try {
                $completeMotionGestureInputEventListener = $this->list->objectArray[$index];
                $completeMotionGestureInputEventListener->onCompleteMotionGestureInputEvent_1($eventObject);
            } catch (\Throwable $jxN67815) {
                $jcN67815 = \JR::caught($jxN67815);
                if (($jcN67815 instanceof \java\lang\Exception)) {
                    $e = $jcN67815;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN67815;
                }
            }
        }
        parent::fireEvent_1($eventObject);
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $completeMotionGestureInputEventListenerInterface = $eventListenerInterface;
        $completeMotionGestureInputEventListenerInterface->onCompleteMotionGestureInputEvent_1($eventObject);
    }
}

\org\allbinary\game\input\CompleteMotionGestureInputEventHandler::jclinit();

