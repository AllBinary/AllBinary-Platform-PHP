<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class SpinnerAI extends \org\allbinary\game\ai\BasicAI {
    public $isEven = false;
    public $direction = null;
    public static $jci_SpinnerAI = false;

    public static function jclinit() {
        if (self::$jci_SpinnerAI) {
            return;
        }
        self::$jci_SpinnerAI = true;
    }

    public function initFields_SpinnerAI() {
        return $this;
    }
    public function jinit_SpinnerAI_3($direction, $ownerLayerInterface, $gameInput) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_SpinnerAI();
        $this->direction = $direction;
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        if ($this->isEven) {
            parent::processKeyAI_1($this->direction[0]);
            $this->isEven = false;
        } else {
            parent::processKeyAI_1(\javax\microedition\lcdui\Canvas::$KEY_NUM1);
            $this->isEven = true;
        }
    }
}

\org\allbinary\game\ag\ai\SpinnerAI::jclinit();

