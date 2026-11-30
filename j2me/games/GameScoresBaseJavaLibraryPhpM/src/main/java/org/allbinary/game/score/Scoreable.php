<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\score;

class Scoreable extends \java\lang\Object_ implements \org\allbinary\game\score\ScoreableInterface {
    public $points = 0;
    public static $jci_Scoreable = false;
    public static $ID = null;

    public static function jclinit() {
        if (self::$jci_Scoreable) {
            return;
        }
        self::$jci_Scoreable = true;
        self::$ID = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(3);
    }

    public function initFields_Scoreable() {
        return $this;
    }
    public function jinit_Scoreable_1($points) {
        $this->jinit_Object_0();
        $this->initFields_Scoreable();
        $this->points = $points;
        return $this;
    }
    public function addPoints_1($points) {
        $this->points = \JR::i32($this->points + $points);
    }
    public function removePoints_1($points) {
        $this->points = \JR::i32($this->points - $points);
    }
    public function setPoints_1($points) {
        $this->points = $points;
    }
    public function getPoints_0() {
        return $this->points;
    }
}

\org\allbinary\game\score\Scoreable::jclinit();

