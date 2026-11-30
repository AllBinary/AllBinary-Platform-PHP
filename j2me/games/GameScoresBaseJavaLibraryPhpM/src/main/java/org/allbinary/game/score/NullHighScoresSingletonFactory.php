<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class NullHighScoresSingletonFactory extends \java\lang\Object_ {
    public static $jci_NullHighScoresSingletonFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_NullHighScoresSingletonFactory) {
            return;
        }
        self::$jci_NullHighScoresSingletonFactory = true;
        self::$SINGLETON = (new \org\allbinary\game\score\HighScores())->jinit_HighScores_3(\org\allbinary\string\CommonStrings::getInstance_0()->LOADING, 'High Scores Not Loaded', \org\allbinary\string\CommonStrings::getInstance_0()->PERIODS);
    }

    public function initFields_NullHighScoresSingletonFactory() {
        return $this;
    }

    public function jinit_NullHighScoresSingletonFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_NullHighScoresSingletonFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\game\score\NullHighScoresSingletonFactory::jclinit();

