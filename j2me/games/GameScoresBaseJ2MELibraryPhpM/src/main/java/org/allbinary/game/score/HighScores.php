<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class HighScores extends \java\lang\Object_ implements \org\allbinary\game\score\HighScoresInterface {
    public $orderedHighScoresList = null;
    public $name = null;
    public $heading = null;
    public $columnOneHeading = null;
    public $columnTwoHeading = null;
    public static $jci_HighScores = false;

    public static function jclinit() {
        if (self::$jci_HighScores) {
            return;
        }
        self::$jci_HighScores = true;
    }

    public function initFields_HighScores() {
        $this->orderedHighScoresList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->columnOneHeading = 'Name';
        return $this;
    }
    public function jinit_HighScores_3($name, $heading, $columnTwoHeading) {
        $this->jinit_Object_0();
        $this->initFields_HighScores();
        $this->name = $name;
        $this->heading = $heading;
        $this->columnTwoHeading = $columnTwoHeading;
        return $this;
    }
    public function setList_1($orderedHighScoresList) {
        $this->orderedHighScoresList = $orderedHighScoresList;
    }
    public function getList_0() {
        return $this->orderedHighScoresList;
    }
    public function getName_0() {
        return $this->name;
    }
    public function getTotal_0() {
        return $this->getList_0()->size_0();
    }
    public function addHighScore_1($newHighScore) {
        $this->orderedHighScoresList->add_1($newHighScore);
    }
    public function getHeading_0() {
        return $this->heading;
    }
    public function getColumnOneHeading_0() {
        return $this->columnOneHeading;
    }
    public function getColumnTwoHeading_0() {
        return $this->columnTwoHeading;
    }
    public function isBestScore_1($newHighScore) {
        return false;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('HighScores: ');
        $stringBuffer->append_1($this->heading);
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->TOTAL_LABEL);
        $stringBuffer->appendint_1($this->orderedHighScoresList->size_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\score\HighScores::jclinit();

