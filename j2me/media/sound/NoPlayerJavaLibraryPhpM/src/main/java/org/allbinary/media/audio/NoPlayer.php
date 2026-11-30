<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\audio;

class NoPlayer extends \org\allbinary\media\audio\BasicPlayer {
    public static $jci_NoPlayer = false;
    public static $NO_PLAYER = null;

    public static function jclinit() {
        if (self::$jci_NoPlayer) {
            return;
        }
        self::$jci_NoPlayer = true;
        self::$NO_PLAYER = (new \org\allbinary\media\audio\NoPlayer())->jinit_NoPlayer_0();
    }

    public function initFields_NoPlayer() {
        return $this;
    }
    public function jinit_NoPlayer_0() {
        $this->jinit_BasicPlayer_0();
        $this->initFields_NoPlayer();
        return $this;
    }
    public function close_0() {
    }
    public function getContentType_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->NULL_STRING;
    }
    public function getControl_1($controlType) {
        return (new \org\allbinary\media\audio\NullControl())->jinit_NullControl_0();
    }
    public function getControls_0() {
        return \JR::newArray(0, null);
    }
}

\org\allbinary\media\audio\NoPlayer::jclinit();

