<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score\remote;

class RemoteHighScoresSubmissionProcessorFactory extends \java\lang\Object_ {
    public static $jci_RemoteHighScoresSubmissionProcessorFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_RemoteHighScoresSubmissionProcessorFactory) {
            return;
        }
        self::$jci_RemoteHighScoresSubmissionProcessorFactory = true;
        self::$SINGLETON = (new \org\allbinary\game\score\remote\RemoteHighScoresSubmissionProcessor())->jinit_RemoteHighScoresSubmissionProcessor_0();
    }

    public function initFields_RemoteHighScoresSubmissionProcessorFactory() {
        return $this;
    }

    public function jinit_RemoteHighScoresSubmissionProcessorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RemoteHighScoresSubmissionProcessorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\game\score\remote\RemoteHighScoresSubmissionProcessorFactory::jclinit();

