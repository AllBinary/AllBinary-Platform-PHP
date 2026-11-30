<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\life;

class Life extends \java\lang\Object_ implements \org\allbinary\game\ag\life\LifeInterface {
    public $lives = 0;
    public $startLives = 0;
    public $maxlives = 0;
    public static $jci_Life = false;
    public static $NO_LIFE = null;

    public static function jclinit() {
        if (self::$jci_Life) {
            return;
        }
        self::$jci_Life = true;
        self::$NO_LIFE = \org\allbinary\game\ag\life\Life::createLife_0();
    }

    public function initFields_Life() {
        return $this;
    }
    public static function createLife_0() {
        try {
            return (new \org\allbinary\game\ag\life\Life())->jinit_Life_2(\JR::i16(0), \JR::i16(0));
        } catch (\Throwable $jxN66082) {
            $jcN66082 = \JR::caught($jxN66082);
            if (($jcN66082 instanceof \java\lang\Exception)) {
                $e = $jcN66082;
            throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
            } else {
                throw $jxN66082;
            }
        }
    }
    public function jinit_Life_2($lives, $maxlives) {
        $this->jinit_Object_0();
        $this->initFields_Life();
        $this->maxlives = $maxlives;
        if (($lives > $this->maxlives)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('To Many Lives'));
        }
        $this->lives = $lives;
        $this->startLives = $lives;
        return $this;
    }
    public function get_0() {
        return $this->lives;
    }
    public function set_1($lives) {
        $this->lives = $lives;
    }
    public function reset_0() {
        $this->lives = $this->startLives;
    }
    public function add_1($lives) {
        if ((!$this->reachedLimit_0())) {
            if ((\JR::i32($this->lives + $lives) <= $this->getMaxlives_0())) {
                $this->lives = \JR::i16((\JR::i32($this->lives + $lives)));
            } else {
                $this->lives = $this->getMaxlives_0();
            }
        }
    }
    public function isAlive_0() {
        if (($this->lives <= 0)) {
            return false;
        } else {
            return true;
        }
    }
    public function getMaxlives_0() {
        return $this->maxlives;
    }
    public function reachedLimit_0() {
        if ((($this->lives > $this->maxlives) || ($this->lives < 0))) {
            return true;
        } else {
            return false;
        }
    }
    public function deaths_1($lives) {
        if ((!$this->reachedLimit_0())) {
            if ((\JR::i32($this->lives - $lives) >= 0)) {
                $this->lives = \JR::i16((\JR::i32($this->lives - $lives)));
            } else {
                $this->lives = 0;
            }
        }
    }
    public function getStartLives_0() {
        return $this->startLives;
    }
    public function setStartLives_1($startLives) {
        $this->startLives = $startLives;
    }
}

\org\allbinary\game\ag\life\Life::jclinit();

