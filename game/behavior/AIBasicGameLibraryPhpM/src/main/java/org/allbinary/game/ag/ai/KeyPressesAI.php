<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class KeyPressesAI extends \org\allbinary\game\ai\BasicAI {
    public $on = false;
    public $keys = null;
    public static $jci_KeyPressesAI = false;

    public static function jclinit() {
        if (self::$jci_KeyPressesAI) {
            return;
        }
        self::$jci_KeyPressesAI = true;
    }

    public function initFields_KeyPressesAI() {
        $this->on = true;
        return $this;
    }
    public function jinit_KeyPressesAI_3($hashtable, $ownerLayerInterface, $gameInput) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_KeyPressesAI();
        $this->keys = \JR::newArray($hashtable->size_0(), null);
        $objectArray = \org\allbinary\util\HashtableUtil::getInstance_0()->getKeysAsArray_1($hashtable);
        $size = \count($objectArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->keys[$index] = $hashtable->get_1($objectArray[$index]);
        }
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        if ($this->on) {
            $index = 0;
            for (; ($index < \count($this->keys)); $index = \JR::i32($index + 1)) {
                parent::processKeyAI_1(\JV::intValue_0($this->keys[$index]));
            }
        }
    }
    public function toggle_0() {
        if ($this->isOn_0()) {
            $this->setOn_1(false);
        } else {
            $this->setOn_1(true);
        }
    }
    public function disable_0() {
        $this->setOn_1(false);
    }
    public function enable_0() {
        $this->setOn_1(true);
    }
    public function setOn_1($on) {
        $this->on = $on;
    }
    public function isOn_0() {
        return $this->on;
    }
}

\org\allbinary\game\ag\ai\KeyPressesAI::jclinit();

