<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class FireworksSound extends \org\allbinary\media\audio\CompositeSound {
    public static $jci_FireworksSound = false;
    public static $soundInterface = null;

    public static function jclinit() {
        if (self::$jci_FireworksSound) {
            return;
        }
        self::$jci_FireworksSound = true;
        self::$soundInterface = (new \org\allbinary\media\audio\FireworksSound())->jinit_FireworksSound_0();
    }

    public function initFields_FireworksSound() {
        return $this;
    }
    public function jinit_FireworksSound_0() {
        $this->jinit_CompositeSound_1('resource:/wav/fireworks.wav');
        $this->initFields_FireworksSound();
        return $this;
    }
    public static function getInstance_0() {
        return self::$soundInterface;
    }
}

\org\allbinary\media\audio\FireworksSound::jclinit();

