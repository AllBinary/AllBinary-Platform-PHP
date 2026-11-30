<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class AttackSound extends \org\allbinary\media\audio\CompositeSound {
    public static $jci_AttackSound = false;
    public static $soundInterface = null;

    public static function jclinit() {
        if (self::$jci_AttackSound) {
            return;
        }
        self::$jci_AttackSound = true;
        self::$soundInterface = (new \org\allbinary\media\audio\AttackSound())->jinit_AttackSound_0();
    }

    public function initFields_AttackSound() {
        return $this;
    }
    public function jinit_AttackSound_0() {
        $this->jinit_CompositeSound_1('resource:/wav/attack.wav');
        $this->initFields_AttackSound();
        return $this;
    }
    public static function getInstance_0() {
        return self::$soundInterface;
    }
}

\org\allbinary\media\audio\AttackSound::jclinit();

