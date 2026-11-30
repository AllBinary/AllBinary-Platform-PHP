<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\event;

class DownGameKeyEventHandlerBase extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $list = null;
    public static $jci_DownGameKeyEventHandlerBase = false;
    public static $TOTAL_LISTENERS = ' Total PlayerGameInput Listeners: ';
    public static $LISTENER_LABEL = ' PlayerGameInput Listener: ';

    public static function jclinit() {
        if (self::$jci_DownGameKeyEventHandlerBase) {
            return;
        }
        self::$jci_DownGameKeyEventHandlerBase = true;
    }

    public function initFields_DownGameKeyEventHandlerBase() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_DownGameKeyEventHandlerBase_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_DownGameKeyEventHandlerBase();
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
                $playerGameInput->onDownGameKeyEvent_1($eventObject);
            } catch (\Throwable $jxN68268) {
                $jcN68268 = \JR::caught($jxN68268);
                if (($jcN68268 instanceof \java\lang\Exception)) {
                    $e = $jcN68268;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN68268;
                }
            }
        }
        parent::fireEvent_1($eventObject);
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $downGameKeyEventListenerInterface = $eventListenerInterface;
        $downGameKeyEventListenerInterface->onDownGameKeyEvent_1($eventObject);
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(parent::toString_0());
        $stringBuffer->append_1(self::$TOTAL_LISTENERS);
        $stringBuffer->appendint_1($this->list->size_0());
        $eventListenerInterface = null;
        $size = $this->list->size_0();
        $index = 0;
        while (($index < $size)) {
            try {
                $eventListenerInterface = $this->list->get_1($index);
                $stringBuffer->append_1(self::$LISTENER_LABEL);
                $stringBuffer->append_1($eventListenerInterface->toString_0());
            } catch (\Throwable $jxN69209) {
                $jcN69209 = \JR::caught($jxN69209);
                if (($jcN69209 instanceof \java\lang\Exception)) {
                    $e = $jcN69209;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->TOSTRING, $e);
                } else {
                    throw $jxN69209;
                }
            }
            $index = \JR::i32($index + 1);
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\input\event\DownGameKeyEventHandlerBase::jclinit();

