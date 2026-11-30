<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class GameBeginSound extends \org\allbinary\media\audio\CompositeSound {
    public static $jci_GameBeginSound = false;
    public static $soundInterface = null;

    public static function jclinit() {
        if (self::$jci_GameBeginSound) {
            return;
        }
        self::$jci_GameBeginSound = true;
        self::$soundInterface = (new \org\allbinary\media\audio\GameBeginSound())->jinit_GameBeginSound_0();
    }

    public function initFields_GameBeginSound() {
        return $this;
    }
    public function jinit_GameBeginSound_0() {
        $this->jinit_CompositeSound_1('resource:/wav/begin.wav');
        $this->initFields_GameBeginSound();
        return $this;
    }
    public static function getInstance_0() {
        return self::$soundInterface;
    }
}

\org\allbinary\media\audio\GameBeginSound::jclinit();

