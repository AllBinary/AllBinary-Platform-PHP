<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\event;

class UpKeyEventHandlerBase extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $list = null;
    public static $jci_UpKeyEventHandlerBase = false;
    public static $TOTAL_LISTENERS = ' Total PlayerGameInput Listeners: ';
    public static $LISTENER_LABEL = ' PlayerGameInput Listener: ';

    public static function jclinit() {
        if (self::$jci_UpKeyEventHandlerBase) {
            return;
        }
        self::$jci_UpKeyEventHandlerBase = true;
    }

    public function initFields_UpKeyEventHandlerBase() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_UpKeyEventHandlerBase_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_UpKeyEventHandlerBase();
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
    public function fireEventForInteger_1($eventObject) {
        $index = $this->list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            try {
                $playerGameInput = $this->list->objectArray[$index];
                $playerGameInput->onUpKeyEvent_1($eventObject);
            } catch (\Throwable $jxN68258) {
                $jcN68258 = \JR::caught($jxN68258);
                if (($jcN68258 instanceof \java\lang\Exception)) {
                    $e = $jcN68258;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68258;
                }
            }
        }
        $index = 0;
        $eventListenerInterface = null;
        while (($index < $this->eventListenerInterfaceList->size_0())) {
            try {
                $eventListenerInterface = $this->eventListenerInterfaceList->get_1($index);
                $this->processForInteger_2($eventObject, $eventListenerInterface);
            } catch (\Throwable $jxN68613) {
                $jcN68613 = \JR::caught($jxN68613);
                if (($jcN68613 instanceof \java\lang\Exception)) {
                    $e = $jcN68613;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68613;
                }
            }
            $index = \JR::i32($index + 1);
        }
    }
    public function processForInteger_2($eventObject, $eventListenerInterface) {
        $upKeyEventListenerInterface = $eventListenerInterface;
        $upKeyEventListenerInterface->onUpKeyEvent_1($eventObject);
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(parent::toString_0());
        $stringBuffer->append_1(self::$TOTAL_LISTENERS);
        $stringBuffer->appendint_1($this->list->size_0());
        $index = 0;
        for (; ($index < $this->list->size_0()); $index = \JR::i32($index + 1)) {
            try {
                $eventListenerInterface = $this->list->get_1($index);
                $stringBuffer->append_1(self::$LISTENER_LABEL);
                $stringBuffer->append_1($eventListenerInterface->toString_0());
            } catch (\Throwable $jxN69370) {
                $jcN69370 = \JR::caught($jxN69370);
                if (($jcN69370 instanceof \java\lang\Exception)) {
                    $e = $jcN69370;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->TOSTRING, $e);
                } else {
                    throw $jxN69370;
                }
            }
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\input\event\UpKeyEventHandlerBase::jclinit();

