<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\event;

class DownKeyEventHandlerBase extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $list = null;
    public static $jci_DownKeyEventHandlerBase = false;
    public static $TOTAL_LISTENERS = ' Total PlayerGameInput Listeners: ';
    public static $LISTENER_LABEL = ' PlayerGameInput Listener: ';

    public static function jclinit() {
        if (self::$jci_DownKeyEventHandlerBase) {
            return;
        }
        self::$jci_DownKeyEventHandlerBase = true;
    }

    public function initFields_DownKeyEventHandlerBase() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_DownKeyEventHandlerBase_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_DownKeyEventHandlerBase();
        return $this;
    }
    public function addListener_1($playerGameInput) {
        if ((!$this->list->contains_1($playerGameInput))) {
            $this->list->add_1($playerGameInput);
        }
    }
    public function removeAllListeners_0() {
        $this->list->clear_0();
        parent::removeAllListeners_0();
    }
    public function removeListenerSingleThreaded_1($eventListenerInterface) {
        $this->list->remove_1($eventListenerInterface);
        parent::removeListenerSingleThreaded_1($eventListenerInterface);
    }
    public function removeListener_1($eventListenerInterface) {
        $this->list->remove_1($eventListenerInterface);
        parent::removeListener_1($eventListenerInterface);
    }
    public function fireEventI_1($eventObject) {
        $index = $this->list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            try {
                $playerGameInput = $this->list->objectArray[$index];
                $playerGameInput->onDownKey_1($eventObject);
            } catch (\Throwable $jxN68408) {
                $jcN68408 = \JR::caught($jxN68408);
                if (($jcN68408 instanceof \java\lang\Exception)) {
                    $e = $jcN68408;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68408;
                }
            }
        }
        $index = 0;
        $eventListenerInterface = null;
        while (($index < $this->eventListenerInterfaceList->size_0())) {
            try {
                $eventListenerInterface = $this->eventListenerInterfaceList->get_1($index);
                $this->processI_2($eventObject, $eventListenerInterface);
            } catch (\Throwable $jxN68767) {
                $jcN68767 = \JR::caught($jxN68767);
                if (($jcN68767 instanceof \java\lang\Exception)) {
                    $e = $jcN68767;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68767;
                }
            }
            $index = \JR::i32($index + 1);
        }
    }
    public function fireEventForGameKeyEvent_1($eventObject) {
        $size = $this->list->size_0();
        $index = $size;
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            try {
                $playerGameInput = $this->list->objectArray[$index];
                $playerGameInput->onDownKeyEvent_1($eventObject);
            } catch (\Throwable $jxN69159) {
                $jcN69159 = \JR::caught($jxN69159);
                if (($jcN69159 instanceof \java\lang\Exception)) {
                    $e = $jcN69159;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN69159;
                }
            }
        }
        $index = 0;
        $eventListenerInterface = null;
        while (($index < $this->eventListenerInterfaceList->size_0())) {
            try {
                $eventListenerInterface = $this->eventListenerInterfaceList->get_1($index);
                $this->processEvent_2($eventObject, $eventListenerInterface);
            } catch (\Throwable $jxN69503) {
                $jcN69503 = \JR::caught($jxN69503);
                if (($jcN69503 instanceof \java\lang\Exception)) {
                    $e = $jcN69503;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN69503;
                }
            }
            $index = \JR::i32($index + 1);
        }
    }
    public function processI_2($eventObject, $eventListenerInterface) {
        $downKeyEventListenerInterface = $eventListenerInterface;
        $downKeyEventListenerInterface->onDownKey_1($eventObject);
    }
    public function processEvent_2($eventObject, $eventListenerInterface) {
        $downKeyEventListenerInterface = $eventListenerInterface;
        $downKeyEventListenerInterface->onDownKeyEvent_1($eventObject);
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(parent::toString_0());
        $stringBuffer->append_1(self::$TOTAL_LISTENERS);
        $stringBuffer->appendint_1($this->list->size_0());
        $eventListenerInterface = null;
        $index = 0;
        for (; ($index < $this->list->size_0()); $index = \JR::i32($index + 1)) {
            try {
                $eventListenerInterface = $this->list->get_1($index);
                $stringBuffer->append_1(self::$LISTENER_LABEL);
                $stringBuffer->append_1($eventListenerInterface->toString_0());
            } catch (\Throwable $jxN70460) {
                $jcN70460 = \JR::caught($jxN70460);
                if (($jcN70460 instanceof \java\lang\Exception)) {
                    $e = $jcN70460;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->TOSTRING, $e);
                } else {
                    throw $jxN70460;
                }
            }
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\input\event\DownKeyEventHandlerBase::jclinit();

