<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\event;

class VirtualKeyboardEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $SHOW_EVENT = null;
    public $HIDE_EVENT = null;
    public static $jci_VirtualKeyboardEventHandler = false;
    public static $gameKeyEventHandler = null;

    public static function jclinit() {
        if (self::$jci_VirtualKeyboardEventHandler) {
            return;
        }
        self::$jci_VirtualKeyboardEventHandler = true;
        self::$gameKeyEventHandler = (new \org\allbinary\input\event\VirtualKeyboardEventHandler())->jinit_VirtualKeyboardEventHandler_0();
    }

    public function initFields_VirtualKeyboardEventHandler() {
        $this->SHOW_EVENT = (new \org\allbinary\input\event\VirtualKeyboardEvent())->jinit_VirtualKeyboardEvent_1(\org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->TRUE);
        $this->HIDE_EVENT = (new \org\allbinary\input\event\VirtualKeyboardEvent())->jinit_VirtualKeyboardEvent_1(\org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        return $this;
    }
    public function jinit_VirtualKeyboardEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_VirtualKeyboardEventHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$gameKeyEventHandler;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $virtualKeyboardEventListenerInterface = $eventListenerInterface;
        $virtualKeyboardEventListenerInterface->onVirtualKeyboardEvent_1($eventObject);
    }
    public function open_0() {
        try {
            \java\lang\Thread::sleep_1(120);
            $this->fireEvent_1($this->SHOW_EVENT);
        } catch (\Throwable $jxN69200) {
            $jcN69200 = \JR::caught($jxN69200);
            if (($jcN69200 instanceof \java\lang\Exception)) {
                $e = $jcN69200;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'open', $e);
            } else {
                throw $jxN69200;
            }
        }
    }
    public function close_0() {
        try {
            \java\lang\Thread::sleep_1(120);
            $this->fireEvent_1($this->HIDE_EVENT);
        } catch (\Throwable $jxN69384) {
            $jcN69384 = \JR::caught($jxN69384);
            if (($jcN69384 instanceof \java\lang\Exception)) {
                $e = $jcN69384;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CLOSE, $e);
            } else {
                throw $jxN69384;
            }
        }
    }
}

\org\allbinary\input\event\VirtualKeyboardEventHandler::jclinit();

