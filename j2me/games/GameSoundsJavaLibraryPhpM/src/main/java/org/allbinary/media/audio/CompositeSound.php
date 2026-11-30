<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class CompositeSound extends \org\allbinary\media\audio\Sound {
    public static $jci_CompositeSound = false;

    public static function jclinit() {
        if (self::$jci_CompositeSound) {
            return;
        }
        self::$jci_CompositeSound = true;
    }

    public function initFields_CompositeSound() {
        return $this;
    }
    public function jinit_CompositeSound_1($resource) {
        $this->jinit_Sound_1($resource);
        $this->initFields_CompositeSound();
        return $this;
    }
    public function init_0() {
        $this->setPlayerP_1((new \org\allbinary\media\audio\PlayerComposite())->jinit_PlayerComposite_2(\org\allbinary\media\audio\AllBinaryMediaManager::createPlayer_1($this->getResource_0()), 570));
    }
}

\org\allbinary\media\audio\CompositeSound::jclinit();

