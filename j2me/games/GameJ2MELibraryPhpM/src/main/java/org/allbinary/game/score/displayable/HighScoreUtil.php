<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score\displayable;

class HighScoreUtil extends \java\lang\Object_ implements \org\allbinary\game\score\HighScoresResultsListener {
    public $logUtil = null;
    public $commonStrings = null;
    public $highScoresFactoryInterface = null;
    public $highScoresArray = null;
    public $highScore = null;
    public $abeClientInformation = null;
    public $gameInfo = null;
    public $highScoresHelper = null;
    public $firstTime = false;
    public static $jci_HighScoreUtil = false;
    public static $SUBMIT_TEXTBOX_COMMAND = null;

    public static function jclinit() {
        if (self::$jci_HighScoreUtil) {
            return;
        }
        self::$jci_HighScoreUtil = true;
        self::$SUBMIT_TEXTBOX_COMMAND = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Submit', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
    }

    public function initFields_HighScoreUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->firstTime = true;
        return $this;
    }
    public function jinit_HighScoreUtil_7($highScoresFactoryInterface, $highScoresHelper, $abeClientInformation, $gameInfo, $cmdListener, $name, $highScore) {
        $this->jinit_Object_0();
        $this->initFields_HighScoreUtil();
        $this->highScoresFactoryInterface = $highScoresFactoryInterface;
        $this->highScoresHelper = $highScoresHelper;
        $this->highScoresArray = $this->highScoresHelper->getHighScoresArray_0();
        $this->highScore = $highScore;
        $this->abeClientInformation = $abeClientInformation;
        $this->gameInfo = $gameInfo;
        return $this;
    }
    public function setHighScoresArray_1($highScoresArray) {
        $this->highScoresArray = $highScoresArray;
        $this->firstTime = false;
        $this->saveHighScore_0();
    }
    public function update_1($name) {
        \org\allbinary\game\score\HighScoreNamePersistanceSingleton::getInstance_0()->save_3($this->abeClientInformation, $this->gameInfo, $name);
        $this->highScore->setName_1($name);
    }
    public function saveHighScore_0() {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonStrings->START)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($this->highScore))->toString_0(), $this, 'saveHighScore');
        $size = \count($this->highScoresArray);
        if (($this->firstTime && ($size == 0))) {
            $this->logUtil->putF_3('Games canvas did not give us any HighScores', $this, 'saveHighScore');
            $this->highScoresFactoryInterface->fetchHighScores_2($this->gameInfo, $this);
            return;
        }
        $highScores = null;
        $highScoresAsString = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $highScores = $this->highScoresArray[$index];
            $highScores->addHighScore_1($this->highScore);
            $highScoresAsString = $highScores->toString_0();
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Added/Adding Score: ')->append_1($highScoresAsString)->toString_0(), $this, 'saveHighScore');
        }
        $this->highScoresHelper->setHighScoresArray_1($this->highScoresArray);
    }
    public function submit_1($myCanvas) {
        $commandListener = $myCanvas->getCustomCommandListener_0();
        $commandListener->commandAction_2(self::$SUBMIT_TEXTBOX_COMMAND, $myCanvas);
    }
}

\org\allbinary\game\score\displayable\HighScoreUtil::jclinit();

