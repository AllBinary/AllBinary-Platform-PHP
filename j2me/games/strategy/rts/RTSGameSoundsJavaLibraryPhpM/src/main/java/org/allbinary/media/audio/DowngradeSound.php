<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class DowngradeSound extends \org\allbinary\media\audio\CompositeSound {
    public static $jci_DowngradeSound = false;
    public static $soundInterface = null;

    public static function jclinit() {
        if (self::$jci_DowngradeSound) {
            return;
        }
        self::$jci_DowngradeSound = true;
        self::$soundInterface = (new \org\allbinary\media\audio\DowngradeSound())->jinit_DowngradeSound_0();
    }

    public function initFields_DowngradeSound() {
        return $this;
    }
    public function jinit_DowngradeSound_0() {
        $this->jinit_CompositeSound_1('resource:/wav/downgrade.wav');
        $this->initFields_DowngradeSound();
        return $this;
    }
    public static function getInstance_0() {
        return self::$soundInterface;
    }
}

\org\allbinary\media\audio\DowngradeSound::jclinit();

