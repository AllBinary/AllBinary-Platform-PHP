<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScoreCommands extends \java\lang\Object_ {
    public $DISPLAY = null;
    public $PERSONAL = null;
    public $WORLD = null;
    public static $jci_HighScoreCommands = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HighScoreCommands) {
            return;
        }
        self::$jci_HighScoreCommands = true;
        self::$instance = (new \org\allbinary\game\score\HighScoreCommands())->jinit_HighScoreCommands_0();
    }

    public function initFields_HighScoreCommands() {
        $this->DISPLAY = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Scores', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->PERSONAL = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Personal', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->WORLD = (new \javax\microedition\lcdui\Command())->jinit_Command_4('World', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        return $this;
    }

    public function jinit_HighScoreCommands_0() {
        $this->jinit_Object_0();
        $this->initFields_HighScoreCommands();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\score\HighScoreCommands::jclinit();

