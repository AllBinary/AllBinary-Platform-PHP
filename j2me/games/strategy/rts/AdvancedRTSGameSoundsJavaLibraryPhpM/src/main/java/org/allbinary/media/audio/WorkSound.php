<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class WorkSound extends \org\allbinary\media\audio\CompositeSound {
    public static $jci_WorkSound = false;
    public static $soundInterface = null;

    public static function jclinit() {
        if (self::$jci_WorkSound) {
            return;
        }
        self::$jci_WorkSound = true;
        self::$soundInterface = (new \org\allbinary\media\audio\WorkSound())->jinit_WorkSound_0();
    }

    public function initFields_WorkSound() {
        return $this;
    }
    public function jinit_WorkSound_0() {
        $this->jinit_CompositeSound_1('resource:/wav/work.wav');
        $this->initFields_WorkSound();
        return $this;
    }
    public static function getInstance_0() {
        return self::$soundInterface;
    }
}

\org\allbinary\media\audio\WorkSound::jclinit();

