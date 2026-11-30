<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class SelectBuildingSound extends \org\allbinary\media\audio\CompositeSound {
    public static $jci_SelectBuildingSound = false;
    public static $soundInterface = null;

    public static function jclinit() {
        if (self::$jci_SelectBuildingSound) {
            return;
        }
        self::$jci_SelectBuildingSound = true;
        self::$soundInterface = (new \org\allbinary\media\audio\SelectBuildingSound())->jinit_SelectBuildingSound_0();
    }

    public function initFields_SelectBuildingSound() {
        return $this;
    }
    public function jinit_SelectBuildingSound_0() {
        $this->jinit_CompositeSound_1('resource:/wav/select_building.wav');
        $this->initFields_SelectBuildingSound();
        return $this;
    }
    public static function getInstance_0() {
        return self::$soundInterface;
    }
}

\org\allbinary\media\audio\SelectBuildingSound::jclinit();

