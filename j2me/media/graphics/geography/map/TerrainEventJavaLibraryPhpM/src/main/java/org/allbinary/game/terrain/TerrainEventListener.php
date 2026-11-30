<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\terrain;

class TerrainEventListener extends \java\lang\Object_ implements \org\allbinary\game\terrain\TerrainEventListenerInterface {
    public $list = null;
    public static $jci_TerrainEventListener = false;

    public static function jclinit() {
        if (self::$jci_TerrainEventListener) {
            return;
        }
        self::$jci_TerrainEventListener = true;
    }

    public function initFields_TerrainEventListener() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_TerrainEventListener_0() {
        $this->jinit_Object_0();
        $this->initFields_TerrainEventListener();
        return $this;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onTerrainEvent_1($terrainEvent) {
        $this->list->clear_0();
        $this->list->add_1($terrainEvent);
    }
    public function getList_0() {
        return $this->list;
    }
}

\org\allbinary\game\terrain\TerrainEventListener::jclinit();

