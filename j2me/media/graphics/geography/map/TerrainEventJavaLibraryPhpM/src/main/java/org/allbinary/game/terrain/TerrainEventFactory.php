<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\terrain;

class TerrainEventFactory extends \java\lang\Object_ implements \org\allbinary\logic\util\event\AllBinaryEventObjectFactoryInterface {
    public static $jci_TerrainEventFactory = false;

    public static function jclinit() {
        if (self::$jci_TerrainEventFactory) {
            return;
        }
        self::$jci_TerrainEventFactory = true;
    }

    public function initFields_TerrainEventFactory() {
        return $this;
    }
    public function jinit_TerrainEventFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TerrainEventFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\game\terrain\TerrainEvent())->jinit_TerrainEvent_1(\org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT);
    }
}

\org\allbinary\game\terrain\TerrainEventFactory::jclinit();

