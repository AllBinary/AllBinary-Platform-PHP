<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\scroller;

class RandomPatrolAI extends \org\allbinary\game\ag\ai\scroller\BasePatrolAI {
    public $changedDirection = false;
    public static $jci_RandomPatrolAI = false;

    public static function jclinit() {
        if (self::$jci_RandomPatrolAI) {
            return;
        }
        self::$jci_RandomPatrolAI = true;
    }

    public function initFields_RandomPatrolAI() {
        $this->changedDirection = true;
        return $this;
    }
    public function jinit_RandomPatrolAI_3($hashtable, $ownerLayerInterface, $gameInput) {
        $this->jinit_BasePatrolAI_3($hashtable, $ownerLayerInterface, $gameInput);
        $this->initFields_RandomPatrolAI();
        $this->updateRandomDistance_0();
        return $this;
    }
    public function updateRandomDistance_0() {
        $this->currentDistance = \org\allbinary\game\rand\MyRandomFactory::getInstance_0()->getAbsoluteNextInt_1(\JV::intValue_0($this->maxDistance));
    }
    public function processAI_1($allBinaryLayerManager) {
        parent::update_0();
        parent::processKeyAI_1($this->keyDirection);
        if ($this->changedDirection) {
            parent::processKeyAI_1(\javax\microedition\lcdui\Canvas::$KEY_NUM1);
            $this->updateRandomDistance_0();
            $this->changedDirection = false;
        }
    }
    public function nextDirection_0() {
        parent::nextDirection_0();
        $this->changedDirection = true;
    }
}

\org\allbinary\game\ag\ai\scroller\RandomPatrolAI::jclinit();

