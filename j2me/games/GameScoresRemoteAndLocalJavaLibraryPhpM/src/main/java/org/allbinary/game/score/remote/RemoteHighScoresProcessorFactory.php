<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score\remote;

class RemoteHighScoresProcessorFactory extends \java\lang\Object_ {
    public static $jci_RemoteHighScoresProcessorFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_RemoteHighScoresProcessorFactory) {
            return;
        }
        self::$jci_RemoteHighScoresProcessorFactory = true;
        self::$SINGLETON = (new \org\allbinary\game\score\remote\RemoteHighScoresProcessor())->jinit_RemoteHighScoresProcessor_0();
    }

    public function initFields_RemoteHighScoresProcessorFactory() {
        return $this;
    }

    public function jinit_RemoteHighScoresProcessorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RemoteHighScoresProcessorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\game\score\remote\RemoteHighScoresProcessorFactory::jclinit();

