<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class UpgradeSound extends \org\allbinary\media\audio\CompositeSound {
    public static $jci_UpgradeSound = false;
    public static $soundInterface = null;

    public static function jclinit() {
        if (self::$jci_UpgradeSound) {
            return;
        }
        self::$jci_UpgradeSound = true;
        self::$soundInterface = (new \org\allbinary\media\audio\UpgradeSound())->jinit_UpgradeSound_0();
    }

    public function initFields_UpgradeSound() {
        return $this;
    }
    public function jinit_UpgradeSound_0() {
        $this->jinit_CompositeSound_1('resource:/wav/upgrade.wav');
        $this->initFields_UpgradeSound();
        return $this;
    }
    public static function getInstance_0() {
        return self::$soundInterface;
    }
}

\org\allbinary\media\audio\UpgradeSound::jclinit();

