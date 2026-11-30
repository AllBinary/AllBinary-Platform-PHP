<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\event;

class RawKeyEventHandler extends \java\lang\Object_ {
    public $logUtil = null;
    public $eventListenerInterfaceList = null;
    public static $jci_RawKeyEventHandler = false;
    public static $instance = null;
    public static $TOTAL_LISTENERS = 'Total Listeners: ';
    public static $LISTENER_LABEL = ' Listener: ';

    public static function jclinit() {
        if (self::$jci_RawKeyEventHandler) {
            return;
        }
        self::$jci_RawKeyEventHandler = true;
        self::$instance = (new \org\allbinary\game\input\event\RawKeyEventHandler())->jinit_RawKeyEventHandler_0();
    }

    public function initFields_RawKeyEventHandler() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_RawKeyEventHandler_0() {
        $this->jinit_Object_0();
        $this->initFields_RawKeyEventHandler();
        $this->eventListenerInterfaceList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function removeAllListeners_0() {
        $this->eventListenerInterfaceList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
    }
    public function addListeners_1($vector) {
        $eventListenerInterface = null;
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $eventListenerInterface = $vector->get_1($index);
            $this->addListener_1($eventListenerInterface);
        }
    }
    public function addListenerSingleThreaded_1($eventListenerInterface) {
        if ((!$this->eventListenerInterfaceList->contains_1($eventListenerInterface))) {
            $this->eventListenerInterfaceList->add_1($eventListenerInterface);
        }
    }
    public function addListener_1($eventListenerInterface) {
        if ((!$this->eventListenerInterfaceList->contains_1($eventListenerInterface))) {
            $this->eventListenerInterfaceList->add_1($eventListenerInterface);
        }
    }
    public function removeListenerSingleThreaded_1($eventListenerInterface) {
        $this->eventListenerInterfaceList->remove_1($eventListenerInterface);
    }
    public function removeListener_1($eventListenerInterface) {
        $this->eventListenerInterfaceList->remove_1($eventListenerInterface);
    }
    public function fireEvent_3($keyCode, $deviceId, $repeated) {
        $eventListenerInterface = null;
        $index = 0;
        while (($index < $this->eventListenerInterfaceList->size_0())) {
            try {
                $eventListenerInterface = $this->eventListenerInterfaceList->get_1($index);
                $this->process_4($keyCode, $deviceId, $repeated, $eventListenerInterface);
            } catch (\Throwable $jxN68950) {
                $jcN68950 = \JR::caught($jxN68950);
                if (($jcN68950 instanceof \java\lang\Exception)) {
                    $e = $jcN68950;
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68950;
                }
            }
            $index = \JR::i32($index + 1);
        }
    }
    public function process_4($keyCode, $deviceId, $repeated, $eventListenerInterface) {
        $eventListenerInterface->onEventRaw_3($keyCode, $deviceId, $repeated);
    }
    public function getEventListenerInterfaceListP_0() {
        return $this->eventListenerInterfaceList;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(self::$TOTAL_LISTENERS);
        $stringBuffer->appendint_1($this->eventListenerInterfaceList->size_0());
        $eventListenerInterface = null;
        $index = 0;
        while (($index < $this->eventListenerInterfaceList->size_0())) {
            try {
                $eventListenerInterface = $this->eventListenerInterfaceList->get_1($index);
                $stringBuffer->append_1(self::$LISTENER_LABEL);
                $stringBuffer->append_1($eventListenerInterface->toString_0());
            } catch (\Throwable $jxN69870) {
                $jcN69870 = \JR::caught($jxN69870);
                if (($jcN69870 instanceof \java\lang\Exception)) {
                    $e = $jcN69870;
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->TOSTRING, $e);
                } else {
                    throw $jxN69870;
                }
            }
            $index = \JR::i32($index + 1);
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\input\event\RawKeyEventHandler::jclinit();

