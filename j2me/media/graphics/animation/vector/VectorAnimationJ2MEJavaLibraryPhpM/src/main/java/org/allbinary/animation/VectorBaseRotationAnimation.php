<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class VectorBaseRotationAnimation extends \org\allbinary\animation\RotationAnimation implements \org\allbinary\animation\VectorAnimationInterface {
    public $currentPoints = null;
    public static $jci_VectorBaseRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_VectorBaseRotationAnimation) {
            return;
        }
        self::$jci_VectorBaseRotationAnimation = true;
    }

    public function initFields_VectorBaseRotationAnimation() {
        $this->currentPoints = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY_ARRAY_ARRAY;
        return $this;
    }
    public function jinit_VectorBaseRotationAnimation_4($angleInfo, $currentPoints, $basicColor, $animationBehavior) {
        $this->jinit_RotationAnimation_3($angleInfo, \org\allbinary\util\CircularIndexUtil::createInstance_1(\JR::idiv(360, $angleInfo->getAngleIncrementInfo_0()->getAngleIncrement_0())), $animationBehavior);
        $this->initFields_VectorBaseRotationAnimation();
        $this->setPoints_1($currentPoints);
        $this->setBasicColorP_1($basicColor);
        return $this;
    }
    public function getAnimationSize_0() {
        return $this->getSize_0();
    }
    public function getFrame_0() {
        return $this->circularIndexUtil->getIndex_0();
    }
    public function setFrame_1($index) {
        $this->circularIndexUtil->setIndex_1($index);
    }
    public function nextFrame_0() {
        $this->circularIndexUtil->next_0();
    }
    public function previousFrame_0() {
        $this->circularIndexUtil->previous_0();
    }
    public function getSize_0() {
        return \count($this->currentPoints);
    }
    public function setSequence_1($sequence) {
    }
    public function getSequence_0() {
        return \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0();
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->basicSetColorUtil->setBasicColorP_2($graphics, $this->basicColor);
        try {
            $nextPointX = 0;
            $nextPointY = 0;
            $nextPoint = null;
            $point = null;
            $currentPointsFrame = $this->currentPoints[$this->circularIndexUtil->getIndex_0()];
            $size = \count($currentPointsFrame);
            $index = \JR::i32($size - 2);
            while ((\JR::preInc($index, -1, 'INT') >= 0)) {
                $nextPoint = $currentPointsFrame[$index];
                $point = $currentPointsFrame[\JR::i32($index + 1)];
                $nextPointX = $nextPoint[0];
                $nextPointY = $nextPoint[1];
                if (($nextPointX != 1000)) {
                    $graphics->drawLine_4(\JR::i32($point[0] + $x), \JR::i32($point[1] + $y), \JR::i32($nextPointX + $x), \JR::i32($nextPointY + $y));
                } else {
                    $index = \JR::i32($index - 1);
                }
            }
        } catch (\Throwable $jxN69616) {
            $jcN69616 = \JR::caught($jxN69616);
            if (($jcN69616 instanceof \java\lang\Exception)) {
                $e = $jcN69616;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'paintVectors', $e);
            } else {
                throw $jxN69616;
            }
        }
    }
    public function getPoints_1($frame) {
        return $this->currentPoints[$frame];
    }
    public function setPoints_1($currentPoints) {
        $this->currentPoints = $currentPoints;
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1(\count($this->currentPoints));
    }
    public function getBasicColorP_0() {
        return parent::getBasicColorP_0();
    }
    public function setBasicColorP_1($basicColor) {
        parent::setBasicColorP_1($basicColor);
    }
}

\org\allbinary\animation\VectorBaseRotationAnimation::jclinit();

