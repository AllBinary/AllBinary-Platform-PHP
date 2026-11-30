<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class GameYouLoseSound extends \org\allbinary\media\audio\CompositeSound {
    public static $jci_GameYouLoseSound = false;
    public static $soundInterface = null;

    public static function jclinit() {
        if (self::$jci_GameYouLoseSound) {
            return;
        }
        self::$jci_GameYouLoseSound = true;
        self::$soundInterface = (new \org\allbinary\media\audio\GameYouLoseSound())->jinit_GameYouLoseSound_0();
    }

    public function initFields_GameYouLoseSound() {
        return $this;
    }
    public function jinit_GameYouLoseSound_0() {
        $this->jinit_CompositeSound_1('resource:/wav/youlose.wav');
        $this->initFields_GameYouLoseSound();
        return $this;
    }
    public static function getInstance_0() {
        return self::$soundInterface;
    }
}

\org\allbinary\media\audio\GameYouLoseSound::jclinit();

