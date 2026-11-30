<?php
// Generated Code Do Not Modify
namespace org\allbinary\ag\weapon\media\audio;

class DropWeaponSound extends \org\allbinary\media\audio\CompositeSound {
    public static $jci_DropWeaponSound = false;
    public static $soundInterface = null;

    public static function jclinit() {
        if (self::$jci_DropWeaponSound) {
            return;
        }
        self::$jci_DropWeaponSound = true;
        self::$soundInterface = (new \org\allbinary\ag\weapon\media\audio\DropWeaponSound())->jinit_DropWeaponSound_0();
    }

    public function initFields_DropWeaponSound() {
        return $this;
    }
    public function jinit_DropWeaponSound_0() {
        $this->jinit_CompositeSound_1('resource:/wav/mine.wav');
        $this->initFields_DropWeaponSound();
        return $this;
    }
    public static function getInstance_0() {
        return self::$soundInterface;
    }
}

\org\allbinary\ag\weapon\media\audio\DropWeaponSound::jclinit();

