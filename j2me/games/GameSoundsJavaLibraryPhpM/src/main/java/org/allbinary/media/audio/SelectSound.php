<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class SelectSound extends \org\allbinary\media\audio\CompositeSound {
    public static $jci_SelectSound = false;
    public static $soundInterface = null;

    public static function jclinit() {
        if (self::$jci_SelectSound) {
            return;
        }
        self::$jci_SelectSound = true;
        self::$soundInterface = (new \org\allbinary\media\audio\SelectSound())->jinit_SelectSound_0();
    }

    public function initFields_SelectSound() {
        return $this;
    }
    public function jinit_SelectSound_0() {
        $this->jinit_CompositeSound_1('resource:/wav/select.wav');
        $this->initFields_SelectSound();
        return $this;
    }
    public static function getInstance_0() {
        return self::$soundInterface;
    }
}

\org\allbinary\media\audio\SelectSound::jclinit();

