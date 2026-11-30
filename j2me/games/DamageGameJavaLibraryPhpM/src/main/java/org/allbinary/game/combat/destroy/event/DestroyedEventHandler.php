<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat\destroy\event;

class DestroyedEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $list = null;
    public static $jci_DestroyedEventHandler = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DestroyedEventHandler) {
            return;
        }
        self::$jci_DestroyedEventHandler = true;
        self::$instance = (new \org\allbinary\game\combat\destroy\event\DestroyedEventHandler())->jinit_DestroyedEventHandler_0();
    }

    public function initFields_DestroyedEventHandler() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_DestroyedEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_DestroyedEventHandler();
        return $this;
    }
    public function addListener_1($collidableDestroyableDamageableLayer) {
        if ((!$this->list->contains_1($collidableDestroyableDamageableLayer))) {
            $this->list->add_1($collidableDestroyableDamageableLayer);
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
                $collidableDestroyableDamageableLayer = $this->list->objectArray[$index];
                $collidableDestroyableDamageableLayer->onDestroyed_1($eventObject);
            } catch (\Throwable $jxN74344) {
                $jcN74344 = \JR::caught($jxN74344);
                if (($jcN74344 instanceof \java\lang\Exception)) {
                    $e = $jcN74344;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN74344;
                }
            }
        }
        parent::fireEvent_1($eventObject);
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $destroyedEventListenerInterface = $eventListenerInterface;
        $destroyedEventListenerInterface->onDestroyed_1($eventObject);
    }
}

\org\allbinary\game\combat\destroy\event\DestroyedEventHandler::jclinit();

