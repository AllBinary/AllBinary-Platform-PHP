<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScore extends \java\lang\Object_ {
    public $id = 0;
    public $name = null;
    public $gameInfo = null;
    public $score = 0;
    public $scoreString = null;
    public static $jci_HighScore = false;

    public static function jclinit() {
        if (self::$jci_HighScore) {
            return;
        }
        self::$jci_HighScore = true;
    }

    public function initFields_HighScore() {
        return $this;
    }
    public function jinit_HighScore_4($id, $name, $gameInfo, $score) {
        $this->jinit_Object_0();
        $this->initFields_HighScore();
        $this->id = $id;
        $this->name = $name;
        $this->gameInfo = $gameInfo;
        $this->score = $score;
        $this->scoreString = \java\lang\Long::toString_1($this->score);
        return $this;
    }
    public function getId_0() {
        return $this->id;
    }
    public function getName_0() {
        return $this->name;
    }
    public function getScore_0() {
        return $this->score;
    }
    public function getAsBytes_0() {
        $byteArrayOutputStream = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0();
        $outputStream = (new \java\io\DataOutputStream())->jinit_DataOutputStream_1($byteArrayOutputStream);
        $outputStream->writeUTF_1($this->getName_0());
        $outputStream->writeLong_1($this->getScore_0());
        return $byteArrayOutputStream->toByteArray_0();
    }
    public function getGameInfo_0() {
        return $this->gameInfo;
    }
    public function getScoreString_0() {
        return $this->scoreString;
    }
    public function setName_1($name) {
        $this->name = $name;
    }
    public function toString_0() {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->name)->append_1($commonSeps->COLON)->appendlong_1($this->score)->append_1($commonSeps->FORWARD_SLASH)->append_1($this->scoreString)->toString_0();
    }
}

\org\allbinary\game\score\HighScore::jclinit();

