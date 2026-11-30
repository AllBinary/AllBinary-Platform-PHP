<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\event\handler;

class BasicEventHandler extends \java\lang\Object_ implements \org\allbinary\logic\util\event\handler\BasicEventHandlerInterface {
    public $logUtil = null;
    public $eventListenerInterfaceList = null;
    public static $jci_BasicEventHandler = false;
    public static $PERFORMANCE_MESSAGE = 'Use Custom onEvent Methods for needed optimization';

    public static function jclinit() {
        if (self::$jci_BasicEventHandler) {
            return;
        }
        self::$jci_BasicEventHandler = true;
    }

    public function initFields_BasicEventHandler() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicEventHandler_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicEventHandler();
        $this->eventListenerInterfaceList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $LISTENER = ' Listener: ';
        $stringBuffer->append_1('Total Listeners: ');
        $stringBuffer->appendint_1($this->eventListenerInterfaceList->size_0());
        $eventListenerInterface = null;
        $index = 0;
        while (($index < $this->eventListenerInterfaceList->size_0())) {
            try {
                $eventListenerInterface = $this->eventListenerInterfaceList->objectArray[$index];
                $stringBuffer->append_1($LISTENER);
                $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($eventListenerInterface));
            } catch (\Throwable $jxN68507) {
                $jcN68507 = \JR::caught($jxN68507);
                if (($jcN68507 instanceof \java\lang\Exception)) {
                    $e = $jcN68507;
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->TOSTRING, $e);
                } else {
                    throw $jxN68507;
                }
            }
            $index = \JR::i32($index + 1);
        }
        return $stringBuffer->toString_0();
    }
    public function removeAllListeners_0() {
        $this->eventListenerInterfaceList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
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
        $index = 0;
        $eventListenerInterface = null;
        while (($index < $this->eventListenerInterfaceList->size_0())) {
            try {
                $eventListenerInterface = $this->eventListenerInterfaceList->objectArray[$index];
                $this->process_2($eventObject, $eventListenerInterface);
            } catch (\Throwable $jxN69492) {
                $jcN69492 = \JR::caught($jxN69492);
                if (($jcN69492 instanceof \java\lang\Exception)) {
                    $e = $jcN69492;
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN69492;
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
}

\org\allbinary\logic\util\event\handler\BasicEventHandler::jclinit();

