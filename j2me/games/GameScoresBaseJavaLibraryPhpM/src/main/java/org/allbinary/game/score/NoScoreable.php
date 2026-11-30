<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class NoScoreable extends \org\allbinary\game\score\Scoreable {
    public static $jci_NoScoreable = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_NoScoreable) {
            return;
        }
        self::$jci_NoScoreable = true;
        self::$SINGLETON = (new \org\allbinary\game\score\NoScoreable())->jinit_NoScoreable_0();
    }

    public function initFields_NoScoreable() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_NoScoreable_0() {
        $this->jinit_Scoreable_1(0);
        $this->initFields_NoScoreable();
        return $this;
    }
    public function addPoints_1($points) {
    }
    public function removePoints_1($points) {
    }
}

\org\allbinary\game\score\NoScoreable::jclinit();

