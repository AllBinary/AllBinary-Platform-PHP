<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\event;

class UpGameKeyEventHandlerBase extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $list = null;
    public static $jci_UpGameKeyEventHandlerBase = false;
    public static $TOTAL_LISTENERS = ' Total PlayerGameInput Listeners: ';
    public static $LISTENER_LABEL = ' PlayerGameInput Listener: ';

    public static function jclinit() {
        if (self::$jci_UpGameKeyEventHandlerBase) {
            return;
        }
        self::$jci_UpGameKeyEventHandlerBase = true;
    }

    public function initFields_UpGameKeyEventHandlerBase() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_UpGameKeyEventHandlerBase_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_UpGameKeyEventHandlerBase();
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
    public function fireEvent_1($eventObject) {
        $index = $this->list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            try {
                $playerGameInput = $this->list->objectArray[$index];
                $playerGameInput->onUpGameKeyEvent_1($eventObject);
            } catch (\Throwable $jxN68278) {
                $jcN68278 = \JR::caught($jxN68278);
                if (($jcN68278 instanceof \java\lang\Exception)) {
                    $e = $jcN68278;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68278;
                }
            }
        }
        parent::fireEvent_1($eventObject);
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $upGameKeyEventListenerInterface = $eventListenerInterface;
        $upGameKeyEventListenerInterface->onUpGameKeyEvent_1($eventObject);
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $size = $this->list->size_0();
        $stringBuffer->append_1(parent::toString_0());
        $stringBuffer->append_1(self::$TOTAL_LISTENERS);
        $stringBuffer->appendint_1($size);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            try {
                $eventListenerInterface = $this->list->get_1($index);
                $stringBuffer->append_1(self::$LISTENER_LABEL);
                $stringBuffer->append_1($eventListenerInterface->toString_0());
            } catch (\Throwable $jxN69171) {
                $jcN69171 = \JR::caught($jxN69171);
                if (($jcN69171 instanceof \java\lang\Exception)) {
                    $e = $jcN69171;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->TOSTRING, $e);
                } else {
                    throw $jxN69171;
                }
            }
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\input\event\UpGameKeyEventHandlerBase::jclinit();

