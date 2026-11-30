<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\terrain;

class TerrainEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public $list = null;
    public static $jci_TerrainEventHandler = false;
    public static $hashtable = null;

    public static function jclinit() {
        if (self::$jci_TerrainEventHandler) {
            return;
        }
        self::$jci_TerrainEventHandler = true;
        self::$hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->NULL_TABLE;
    }

    public function initFields_TerrainEventHandler() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function init_0() {
        self::$hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
    }
    public static function getInstance_1($anyType) {
        $eventHandlerCanBeNull = self::$hashtable->get_1($anyType);
        if (($eventHandlerCanBeNull === null)) {
            $eventHandlerCanBeNull = (new \org\allbinary\game\terrain\TerrainEventHandler())->jinit_TerrainEventHandler_0();
            self::$hashtable->put_2($anyType, $eventHandlerCanBeNull);
        }
        return $eventHandlerCanBeNull;
    }
    public function jinit_TerrainEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_TerrainEventHandler();
        return $this;
    }
    public function addListener_1($terrainEventListener) {
        if ((!$this->list->contains_1($terrainEventListener))) {
            $this->list->add_1($terrainEventListener);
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
                $terrainEventListener = $this->list->get_1($index);
                $terrainEventListener->onTerrainEvent_1($eventObject);
            } catch (\Throwable $jxN69435) {
                $jcN69435 = \JR::caught($jxN69435);
                if (($jcN69435 instanceof \java\lang\Exception)) {
                    $e = $jcN69435;
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, \org\allbinary\logic\util\event\EventStrings::getInstance_0()->FIRE_EVENT, $e);
                } else {
                    throw $jxN69435;
                }
            }
        }
        parent::fireEvent_1($eventObject);
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $terrainEventListenerInterface = $eventListenerInterface;
        $terrainEventListenerInterface->onTerrainEvent_1($eventObject);
    }
}

\org\allbinary\game\terrain\TerrainEventHandler::jclinit();

