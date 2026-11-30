<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class RemoteErrorHighScoresSingletonFactory extends \java\lang\Object_ {
    public static $jci_RemoteErrorHighScoresSingletonFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_RemoteErrorHighScoresSingletonFactory) {
            return;
        }
        self::$jci_RemoteErrorHighScoresSingletonFactory = true;
        self::$SINGLETON = (new \org\allbinary\game\score\HighScores())->jinit_HighScores_3(\org\allbinary\string\CommonStrings::getInstance_0()->LOADING, 'Remote High Scores Did Not Load', \org\allbinary\string\CommonStrings::getInstance_0()->PERIODS);
    }

    public function initFields_RemoteErrorHighScoresSingletonFactory() {
        return $this;
    }

    public function jinit_RemoteErrorHighScoresSingletonFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RemoteErrorHighScoresSingletonFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\game\score\RemoteErrorHighScoresSingletonFactory::jclinit();

