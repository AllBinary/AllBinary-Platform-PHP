<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\vector;

class LineAnimation extends \org\allbinary\animation\Animation implements \org\allbinary\graphics\color\ColorCompositeInterface, \org\allbinary\layer\PositionInterface {
    public $newLine = null;
    public $tempLine = null;
    public $line = null;
    public static $jci_LineAnimation = false;

    public static function jclinit() {
        if (self::$jci_LineAnimation) {
            return;
        }
        self::$jci_LineAnimation = true;
    }

    public function initFields_LineAnimation() {
        $this->newLine = \JR::newArray2(2, 2, 0);
        $this->tempLine = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY_ARRAY;
        $this->line = \JR::newArray2(2, 2, 0);
        return $this;
    }
    public function jinit_LineAnimation_1($basicColor) {
        $this->jinit_Animation_0();
        $this->initFields_LineAnimation();
        $this->setBasicColorP_1($basicColor);
        return $this;
    }
    public function init_2($x, $y) {
        $this->newLine[0][0] = $x;
        $this->newLine[0][1] = $y;
        $this->newLine[1][0] = $x;
        $this->newLine[1][1] = $y;
        $this->tempLine = $this->line;
        $this->line = $this->newLine;
        $this->newLine = $this->tempLine;
    }
    public function setPosition_3($x, $y, $z) {
        $this->newLine[0][0] = $this->line[1][0];
        $this->newLine[0][1] = $this->line[1][1];
        $this->newLine[1][0] = $x;
        $this->newLine[1][1] = $y;
        $this->tempLine = $this->line;
        $this->line = $this->newLine;
        $this->newLine = $this->tempLine;
    }
    public function paintXY_3($graphics, $x, $y) {
        $currentLine = $this->line;
        $this->basicSetColorUtil->setBasicColorP3_3($graphics, $this->getBasicColorP_0(), $this->getColor_0());
        $graphics->drawLine_4($currentLine[0][0], $currentLine[0][1], $currentLine[1][0], $currentLine[1][1]);
    }
    public function nextFrame_0() {
    }
    public function getBasicColorP_0() {
        return parent::getBasicColorP_0();
    }
    public function setBasicColorP_1($basicColor) {
        parent::setBasicColorP_1($basicColor);
    }
}

\org\allbinary\animation\vector\LineAnimation::jclinit();

