<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\event\handler;

class BasicEventHandler extends \java\lang\Object_ implements \org\allbinary\logic\util\event\handler\BasicEventHandlerInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $eventStrings = null;
    public $eventListenerInterfaceList = null;
    public static $jci_BasicEventHandler = false;

    public static function jclinit() {
        if (self::$jci_BasicEventHandler) {
            return;
        }
        self::$jci_BasicEventHandler = true;
    }

    public function initFields_BasicEventHandler() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->eventStrings = \org\allbinary\logic\util\event\EventStrings::getInstance_0();
        return $this;
    }
    public function jinit_BasicEventHandler_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicEventHandler();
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
            $this->addListenerInterface_1($eventListenerInterface);
        }
    }
    public function removeListeners_1($vector) {
        $eventListenerInterface = null;
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $eventListenerInterface = $vector->get_1($index);
            $this->removeListener_1($eventListenerInterface);
        }
    }
    public function addListenerSingleThreaded_1($eventListenerInterface) {
        if ((!$this->eventListenerInterfaceList->contains_1($eventListenerInterface))) {
            $this->eventListenerInterfaceList->add_1($eventListenerInterface);
        }
    }
    public function addListenerInterface_1($eventListenerInterface) {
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
    public function fireEvent_1($eventObject) {
        $eventListenerInterface = null;
        $index = 0;
        while (($index < $this->eventListenerInterfaceList->size_0())) {
            try {
                $eventListenerInterface = $this->eventListenerInterfaceList->get_1($index);
                $this->process_2($eventObject, $eventListenerInterface);
            } catch (\Throwable $jxN69625) {
                $jcN69625 = \JR::caught($jxN69625);
                if (($jcN69625 instanceof \java\lang\Exception)) {
                    $e = $jcN69625;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->eventStrings->FIRE_EVENT, $e);
                } else {
                    throw $jxN69625;
                }
            }
            $index = \JR::i32($index + 1);
        }
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $eventListenerInterface->onEvent_1($eventObject);
    }
    public function getEventListenerInterfaceListP_0() {
        return $this->eventListenerInterfaceList;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->eventStrings->TOTAL_LISTENERS);
        $stringBuffer->appendint_1($this->eventListenerInterfaceList->size_0());
        $eventListenerInterface = null;
        $index = 0;
        while (($index < $this->eventListenerInterfaceList->size_0())) {
            try {
                $eventListenerInterface = $this->eventListenerInterfaceList->get_1($index);
                $stringBuffer->append_1($this->eventStrings->LISTENER_LABEL);
                $stringBuffer->append_1($eventListenerInterface->toString_0());
            } catch (\Throwable $jxN70353) {
                $jcN70353 = \JR::caught($jxN70353);
                if (($jcN70353 instanceof \java\lang\Exception)) {
                    $e = $jcN70353;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->TOSTRING, $e);
                } else {
                    throw $jxN70353;
                }
            }
            $index = \JR::i32($index + 1);
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\logic\util\event\handler\BasicEventHandler::jclinit();

