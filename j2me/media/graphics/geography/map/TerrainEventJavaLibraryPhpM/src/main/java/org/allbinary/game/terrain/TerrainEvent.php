<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\terrain;

class TerrainEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $basicTerrainInfo = null;
    public static $jci_TerrainEvent = false;

    public static function jclinit() {
        if (self::$jci_TerrainEvent) {
            return;
        }
        self::$jci_TerrainEvent = true;
    }

    public function initFields_TerrainEvent() {
        $this->basicTerrainInfo = \org\allbinary\game\terrain\BasicTerrainInfo::$NULL_BASIC_TERRAIN_INFO;
        return $this;
    }
    public function jinit_TerrainEvent_1($basicTerrainInfo) {
        $this->jinit_AllBinaryEventObject_1($basicTerrainInfo);
        $this->initFields_TerrainEvent();
        $this->setBasicTerrainInfo_1($this->basicTerrainInfo);
        return $this;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1("TerrainEvent: \n");
        $stringBuffer->append_1('LayerInterface: ');
        $stringBuffer->append_1($this->basicTerrainInfo->toString_0());
        return $stringBuffer->toString_0();
    }
    public function getBasicTerrainInfo_0() {
        return $this->basicTerrainInfo;
    }
    public function setBasicTerrainInfo_1($basicTerrainInfo) {
        $this->basicTerrainInfo = $basicTerrainInfo;
    }
    public function setBasicTerrainInfoForCircularStaticPool_1($basicTerrainInfo) {
        $this->basicTerrainInfo = $basicTerrainInfo;
    }
}

\org\allbinary\game\terrain\TerrainEvent::jclinit();

