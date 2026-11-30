<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class ErrorSound extends \org\allbinary\media\audio\CompositeSound {
    public static $jci_ErrorSound = false;
    public static $soundInterface = null;

    public static function jclinit() {
        if (self::$jci_ErrorSound) {
            return;
        }
        self::$jci_ErrorSound = true;
        self::$soundInterface = (new \org\allbinary\media\audio\ErrorSound())->jinit_ErrorSound_0();
    }

    public function initFields_ErrorSound() {
        return $this;
    }
    public function jinit_ErrorSound_0() {
        $this->jinit_CompositeSound_1('resource:/wav/error.wav');
        $this->initFields_ErrorSound();
        return $this;
    }
    public static function getInstance_0() {
        return self::$soundInterface;
    }
}

\org\allbinary\media\audio\ErrorSound::jclinit();

