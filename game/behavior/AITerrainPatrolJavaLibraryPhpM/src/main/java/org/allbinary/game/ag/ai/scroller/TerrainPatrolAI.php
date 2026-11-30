<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\scroller;

class TerrainPatrolAI extends \org\allbinary\game\ag\ai\scroller\PacePatrolAI {
    public $terrainEventListener = null;
    public $DOWN = null;
    public $CLIFF = null;
    public static $jci_TerrainPatrolAI = false;

    public static function jclinit() {
        if (self::$jci_TerrainPatrolAI) {
            return;
        }
        self::$jci_TerrainPatrolAI = true;
    }

    public function initFields_TerrainPatrolAI() {
        $this->terrainEventListener = (new \org\allbinary\game\terrain\TerrainEventListener())->jinit_TerrainEventListener_0();
        $this->DOWN = \org\allbinary\math\AngleFactory::getInstance_0()->DOWN;
        $this->CLIFF = (new \org\allbinary\game\terrain\BasicTerrainInfo())->jinit_BasicTerrainInfo_1($this->DOWN);
        return $this;
    }
    public function jinit_TerrainPatrolAI_3($hashtable, $ownerLayerInterface, $gameInput) {
        $this->jinit_PacePatrolAI_3($hashtable, $ownerLayerInterface, $gameInput);
        $this->initFields_TerrainPatrolAI();
        \org\allbinary\game\terrain\TerrainEventHandler::getInstance_1($ownerLayerInterface)->addListener_1($this->terrainEventListener);
        $this->terrainEventListener->onTerrainEvent_1(\org\allbinary\game\terrain\TerrainEventCircularStaticPool::getInstance_0()->getNext_1($this->CLIFF));
        return $this;
    }
    public function update_0() {
        parent::update_0();
        $this->changeDirectionIfCliffReached_0();
    }
    public function changeDirectionIfCliffReached_0() {
        $list = $this->terrainEventListener->getList_0();
        $size = $list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $terrainEvent = $list->removeAt_1($index);
            $basicTerrainInfo = $terrainEvent->getBasicTerrainInfo_0();
            $angle = $basicTerrainInfo->getAngle_0();
            if (($angle === $this->DOWN)) {
                $this->nextDirection_0();
                if ((!$this->isFollowLimitedByTerrain)) {
                    $this->logUtil->putF_3('Following Limited', $this, 'onTerrainEvent');
                    $this->isFollowLimitedByTerrain = true;
                }
            }
        }
    }
}

\org\allbinary\game\ag\ai\scroller\TerrainPatrolAI::jclinit();

