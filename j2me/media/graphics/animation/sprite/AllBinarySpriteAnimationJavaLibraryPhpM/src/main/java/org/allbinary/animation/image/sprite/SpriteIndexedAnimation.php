<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image\sprite;

class SpriteIndexedAnimation extends \org\allbinary\animation\IndexedAnimation implements \org\allbinary\graphics\color\ColorCompositeInterface {
    public $sprite = null;
    public $image = null;
    public $basicColorArray = null;
    public static $jci_SpriteIndexedAnimation = false;

    public static function jclinit() {
        if (self::$jci_SpriteIndexedAnimation) {
            return;
        }
        self::$jci_SpriteIndexedAnimation = true;
    }

    public function initFields_SpriteIndexedAnimation() {
        return $this;
    }
    public function jinit_SpriteIndexedAnimation_4($sprite, $image, $basicColorArray, $animationBehavior) {
        $this->jinit_IndexedAnimation_1($animationBehavior);
        $this->initFields_SpriteIndexedAnimation();
        $this->sprite = $sprite;
        $this->image = $image;
        $this->basicColorArray = $basicColorArray;
        if (((\count($this->basicColorArray) != 0) && ($this->getSize_0() != \count($this->basicColorArray)))) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->TOTAL_LABEL)->appendint_1($this->getSize_0())->append_1('!=')->appendint_1(\count($this->basicColorArray))->toString_0()));
        }
        return $this;
    }
    public function getAnimationSize_0() {
        return $this->getSize_0();
    }
    public function setBasicColorP_1($basicColor) {
        $index = 0;
        for (; ($index < \count($this->basicColorArray)); $index = \JR::i32($index + 1)) {
            if (($basicColor === $this->basicColorArray[$index])) {
                $this->setFrame_1($index);
                break;
            }
        }
    }
    public function getBasicColorP_0() {
        if ((\count($this->basicColorArray) < $this->getFrame_0())) {
            return $this->basicColorArray[$this->getFrame_0()];
        } else {
            return \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE;
        }
    }
    public function paintFrame_4($graphics, $frame, $x, $y) {
        $this->setFrame_1($frame);
        $this->sprite->setPosition_2($x, $y);
        $this->sprite->paint_1($graphics);
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->sprite->setPosition_2($x, $y);
        $this->sprite->paint_1($graphics);
    }
    public function paint_1($graphics) {
        $this->sprite->paint_1($graphics);
    }
    public function nextFrame_0() {
        $this->sprite->nextFrame_0();
    }
    public function previousFrame_0() {
        $this->sprite->prevFrame_0();
    }
    public function getSize_0() {
        return $this->sprite->getRawFrameCount_0();
    }
    public function setFrame_1($frame) {
        $this->sprite->setFrame_1($frame);
    }
    public function getFrame_0() {
        return $this->sprite->getFrame_0();
    }
    public function isLastFrame_0() {
        if (($this->sprite->getFrame_0() == \JR::i32($this->getSize_0() - 1))) {
            return true;
        } else {
            return false;
        }
    }
    public function getLastFrame_0() {
        return $this->getSize_0();
    }
    public function setSequence_1($sequence) {
    }
    public function getSequence_0() {
        return \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0();
    }
    public function close_0() {
    }
    public function finalize_0() {
    }
}

\org\allbinary\animation\image\sprite\SpriteIndexedAnimation::jclinit();

