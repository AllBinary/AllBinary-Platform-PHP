<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio\music;

class MusicStrings extends \java\lang\Object_ {
    public $SONG_EXTRA = null;
    public $LEFT_VOLUME = null;
    public $RIGHT_VOLUME = null;
    public static $jci_MusicStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MusicStrings) {
            return;
        }
        self::$jci_MusicStrings = true;
        self::$instance = (new \org\allbinary\media\audio\music\MusicStrings())->jinit_MusicStrings_0();
    }

    public function initFields_MusicStrings() {
        $this->SONG_EXTRA = 'SONG';
        $this->LEFT_VOLUME = 'LEFT_VOLUME';
        $this->RIGHT_VOLUME = 'RIGHT_VOLUME';
        return $this;
    }

    public function jinit_MusicStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_MusicStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\media\audio\music\MusicStrings::jclinit();

