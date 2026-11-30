<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class GameYouWinSound extends \org\allbinary\media\audio\CompositeSound {
    public static $jci_GameYouWinSound = false;
    public static $soundInterface = null;

    public static function jclinit() {
        if (self::$jci_GameYouWinSound) {
            return;
        }
        self::$jci_GameYouWinSound = true;
        self::$soundInterface = (new \org\allbinary\media\audio\GameYouWinSound())->jinit_GameYouWinSound_0();
    }

    public function initFields_GameYouWinSound() {
        return $this;
    }
    public function jinit_GameYouWinSound_0() {
        $this->jinit_CompositeSound_1('resource:/wav/youwin.wav');
        $this->initFields_GameYouWinSound();
        return $this;
    }
    public static function getInstance_0() {
        return self::$soundInterface;
    }
}

\org\allbinary\media\audio\GameYouWinSound::jclinit();

