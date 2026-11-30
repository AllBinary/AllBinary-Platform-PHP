<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio\music;

class MusicManagerFactory extends \java\lang\Object_ {
    public static $jci_MusicManagerFactory = false;

    public static function jclinit() {
        if (self::$jci_MusicManagerFactory) {
            return;
        }
        self::$jci_MusicManagerFactory = true;
    }

    public function initFields_MusicManagerFactory() {
        return $this;
    }

    public function jinit_MusicManagerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_MusicManagerFactory();
        return $this;
    }
    public static function createMusicManager_1($soundList) {
        return (new \org\allbinary\media\audio\music\MusicManager())->jinit_MusicManager_2(\JR::classOf('\org\allbinary\media\audio\music\MusicService'), $soundList);
    }
}

\org\allbinary\media\audio\music\MusicManagerFactory::jclinit();

