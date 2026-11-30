<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score\remote;

class RemoteHighScoresData extends \java\lang\Object_ {
    public $HIGH_SCORES = null;
    public $CUSTOMER_USER_NAME = null;
    public $DISPLAY_NAME = null;
    public $SCORE = null;
    public $GAME_INFO = null;
    public $GAME_CONFIGURATION = null;
    public static $jci_RemoteHighScoresData = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_RemoteHighScoresData) {
            return;
        }
        self::$jci_RemoteHighScoresData = true;
        self::$SINGLETON = (new \org\allbinary\game\score\remote\RemoteHighScoresData())->jinit_RemoteHighScoresData_0();
    }

    public function initFields_RemoteHighScoresData() {
        $this->HIGH_SCORES = 'HIGH_SCORES';
        $this->CUSTOMER_USER_NAME = 'CUSTOMER_USER_NAME';
        $this->DISPLAY_NAME = 'DISPLAY_NAME';
        $this->SCORE = 'SCORE';
        $this->GAME_INFO = 'GAME_INFO';
        $this->GAME_CONFIGURATION = 'GAME_CONFIGURATION';
        return $this;
    }

    public function jinit_RemoteHighScoresData_0() {
        $this->jinit_Object_0();
        $this->initFields_RemoteHighScoresData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\game\score\remote\RemoteHighScoresData::jclinit();

