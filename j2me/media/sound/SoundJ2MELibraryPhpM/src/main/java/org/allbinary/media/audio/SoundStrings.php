<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class SoundStrings extends \java\lang\Object_ {
    public $STOP_ALL = null;
    public $CLOSE_ALL = null;
    public $SOUND = null;
    public $INIT_SOUND = null;
    public $STOPPING_SOUND = null;
    public $CLOSING_SOUND = null;
    public static $jci_SoundStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SoundStrings) {
            return;
        }
        self::$jci_SoundStrings = true;
        self::$instance = (new \org\allbinary\media\audio\SoundStrings())->jinit_SoundStrings_0();
    }

    public function initFields_SoundStrings() {
        $this->STOP_ALL = 'stopAll';
        $this->CLOSE_ALL = 'closeAll';
        $this->SOUND = ' Sound: ';
        $this->INIT_SOUND = 'Initializing Sound: ';
        $this->STOPPING_SOUND = 'Stopping Sound: ';
        $this->CLOSING_SOUND = 'Closing Sound: ';
        return $this;
    }

    public function jinit_SoundStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_SoundStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\media\audio\SoundStrings::jclinit();

