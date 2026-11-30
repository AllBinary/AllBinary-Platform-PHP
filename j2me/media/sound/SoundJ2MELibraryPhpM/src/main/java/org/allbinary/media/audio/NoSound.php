<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class NoSound extends \org\allbinary\media\audio\Sound {
    public static $jci_NoSound = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NoSound) {
            return;
        }
        self::$jci_NoSound = true;
        self::$instance = (new \org\allbinary\media\audio\NoSound())->jinit_NoSound_0();
    }

    public function initFields_NoSound() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_NoSound_0() {
        $this->jinit_Sound_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->initFields_NoSound();
        $this->setPlayerP_1(\org\allbinary\media\audio\NoPlayer::$NO_PLAYER);
        return $this;
    }
}

\org\allbinary\media\audio\NoSound::jclinit();

