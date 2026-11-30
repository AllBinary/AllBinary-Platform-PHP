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
            } catch (\Throwable $jxN68232) {
                $jcN68232 = \JR::caught($jxN68232);
                if (($jcN68232 instanceof \java\lang\Exception)) {
                    $e = $jcN68232;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68232;
                }
            }
        }
        $index = 0;
        $eventListenerInterface = null;
        while (($index < $this->eventListenerInterfaceList->size_0())) {
            try {
                $eventListenerInterface = $this->eventListenerInterfaceList->get_1($index);
                $this->processForInteger_2($eventObject, $eventListenerInterface);
            } catch (\Throwable $jxN68587) {
                $jcN68587 = \JR::caught($jxN68587);
                if (($jcN68587 instanceof \java\lang\Exception)) {
                    $e = $jcN68587;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68587;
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
            } catch (\Throwable $jxN69344) {
                $jcN69344 = \JR::caught($jxN69344);
                if (($jcN69344 instanceof \java\lang\Exception)) {
                    $e = $jcN69344;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->TOSTRING, $e);
                } else {
                    throw $jxN69344;
                }
            }
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\input\event\UpKeyEventHandlerBase::jclinit();

