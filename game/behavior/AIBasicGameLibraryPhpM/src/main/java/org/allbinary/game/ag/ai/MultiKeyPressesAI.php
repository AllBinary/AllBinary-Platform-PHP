<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class MultiKeyPressesAI extends \org\allbinary\game\ag\ai\KeyPressesAI {
    public $toggleTimeHelper = null;
    public $gameTickTimeDelayHelper = null;
    public static $jci_MultiKeyPressesAI = false;

    public static function jclinit() {
        if (self::$jci_MultiKeyPressesAI) {
            return;
        }
        self::$jci_MultiKeyPressesAI = true;
    }

    public function initFields_MultiKeyPressesAI() {
        $this->toggleTimeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(600);
        $this->gameTickTimeDelayHelper = \org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0();
        return $this;
    }
    public function jinit_MultiKeyPressesAI_3($hashtable, $ownerLayerInterface, $gameInput) {
        $this->jinit_KeyPressesAI_3($hashtable, $ownerLayerInterface, $gameInput);
        $this->initFields_MultiKeyPressesAI();
        $this->update_0();
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
    }
    public function update_0() {
        $gameInput = $this->getGameInput_0();
        $keys = $this->keys;
        $size = \count($keys);
        if ($this->isOn_0()) {
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $key = \JV::intValue_0($keys[$index]);
                if (($key != -1)) {
                    $gameInput->add_1($this->gameKeyEventFactory->getInstanceForKey_2($this, $key));
                }
            }
        } else {
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $key = \JV::intValue_0($keys[$index]);
                if (($key != -1)) {
                    $gameInput->addForRemoval_1($this->gameKeyEventFactory->getInstanceForKey_2($this, $key));
                }
            }
        }
    }
    public function toggle_0() {
        if ($this->toggleTimeHelper->isTime_1($this->gameTickTimeDelayHelper->startTime)) {
            parent::toggle_0();
            $this->update_0();
        }
    }
    public function disable_0() {
        if ($this->toggleTimeHelper->isTime_1($this->gameTickTimeDelayHelper->startTime)) {
            parent::disable_0();
            $this->update_0();
        }
    }
    public function enable_0() {
        if ($this->toggleTimeHelper->isTime_1($this->gameTickTimeDelayHelper->startTime)) {
            parent::enable_0();
            $this->update_0();
        }
    }
}

\org\allbinary\game\ag\ai\MultiKeyPressesAI::jclinit();

