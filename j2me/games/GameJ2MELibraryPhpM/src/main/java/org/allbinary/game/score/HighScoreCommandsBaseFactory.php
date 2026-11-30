<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScoreCommandsBaseFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $HIGH_SCORE_COMMANDS = null;
    public static $jci_HighScoreCommandsBaseFactory = false;

    public static function jclinit() {
        if (self::$jci_HighScoreCommandsBaseFactory) {
            return;
        }
        self::$jci_HighScoreCommandsBaseFactory = true;
    }

    public function initFields_HighScoreCommandsBaseFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_HighScoreCommandsBaseFactory_1($HIGH_SCORE_COMMANDS) {
        $this->jinit_Object_0();
        $this->initFields_HighScoreCommandsBaseFactory();
        $this->HIGH_SCORE_COMMANDS = $HIGH_SCORE_COMMANDS;
        return $this;
    }
    public function isHighScoreCommand_1($command) {
        $index = \JR::i32(\count($this->HIGH_SCORE_COMMANDS) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            if (($command === $this->HIGH_SCORE_COMMANDS[$index])) {
                return true;
            }
        }
        return false;
    }
    public function getIndex_1($command) {
        $index = \JR::i32(\count($this->HIGH_SCORE_COMMANDS) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            if (($command === $this->HIGH_SCORE_COMMANDS[$index])) {
                return $index;
            }
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Such Command'));
    }
}

\org\allbinary\game\score\HighScoreCommandsBaseFactory::jclinit();

