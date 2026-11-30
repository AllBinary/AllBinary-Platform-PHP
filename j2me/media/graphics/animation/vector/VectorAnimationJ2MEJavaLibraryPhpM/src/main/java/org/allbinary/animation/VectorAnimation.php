<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class VectorAnimation extends \org\allbinary\animation\IndexedAnimation implements \org\allbinary\animation\VectorAnimationInterface {
    public $currentPoints = null;
    public $circularIndexUtil = null;
    public static $jci_VectorAnimation = false;

    public static function jclinit() {
        if (self::$jci_VectorAnimation) {
            return;
        }
        self::$jci_VectorAnimation = true;
    }

    public function initFields_VectorAnimation() {
        $this->currentPoints = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY_ARRAY_ARRAY;
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1(0);
        return $this;
    }
    public static function createVectorAnimation_3($currentPoints2, $basicColor, $animationBehavior) {
        $currentPoints = \JR::newArray3(1, \count($currentPoints2), 2, 0);
        $size = \count($currentPoints2);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $currentPoints[0][$index][0] = $currentPoints2[$index][0];
            $currentPoints[0][$index][1] = $currentPoints2[$index][1];
        }
        return (new \org\allbinary\animation\VectorAnimation())->jinit_VectorAnimation_3($currentPoints, $basicColor, $animationBehavior);
    }
    public function jinit_VectorAnimation_3($currentPoints, $basicColor, $animationBehavior) {
        $this->jinit_IndexedAnimation_1($animationBehavior);
        $this->initFields_VectorAnimation();
        $this->setPoints_1($currentPoints);
        $this->setBasicColorP_1($basicColor);
        return $this;
    }
    public function setBasicColorP_1($basicColor) {
        $changed = false;
        if ((($this->getBasicColorP_0() === null) || ($this->getBasicColorP_0()->intValue_0() != $basicColor->intValue_0()))) {
            $changed = true;
        }
        parent::setBasicColorP_1($basicColor);
        if ($changed) {
            $this->updateModifiers_0();
        }
    }
    public function changeBasicColor_1($basicColor) {
        $changed = false;
        if ((($this->getChangeBasicColor_0() === null) || (\JV::intValue_0($this->getChangeBasicColor_0()) != $basicColor->intValue_0()))) {
            $changed = true;
        }
        parent::changeBasicColor_1($basicColor);
        if ($changed) {
            $this->updateModifiers_0();
        }
    }
    public function setAlpha_1($alpha) {
        $changed = false;
        if (($this->alphaP != $alpha)) {
            $changed = true;
        }
        parent::setAlpha_1($alpha);
        if ($changed) {
            $this->updateModifiers_0();
        }
    }
    public function setScale_2($scaleX, $scaleY) {
    }
    public function setMaxScale_2($maxScaleX, $maxScaleY) {
    }
    public function updateModifiers_0() {
    }
    public function getAnimationSize_0() {
        return $this->getSize_0();
    }
    public function getSize_0() {
        return \count($this->currentPoints);
    }
    public function setSequence_1($sequence) {
    }
    public function getSequence_0() {
        return \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0();
    }
    public function nextFrame_0() {
        $this->circularIndexUtil->next_0();
    }
    public function previousFrame_0() {
        $this->circularIndexUtil->previous_0();
    }
    public function paintVectors_3($graphics, $x, $y) {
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
        } catch (\Throwable $jxN71082) {
            $jcN71082 = \JR::caught($jxN71082);
            if (($jcN71082 instanceof \java\lang\Exception)) {
                $e = $jcN71082;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'paintVectors', $e);
            } else {
                throw $jxN71082;
            }
        }
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->basicSetColorUtil->setBasicColorP_2($graphics, $this->basicColor);
        $this->paintVectors_3($graphics, $x, $y);
    }
    public function getFrame_0() {
        return $this->circularIndexUtil->getIndex_0();
    }
    public function setFrame_1($index) {
        $this->circularIndexUtil->setIndex_1($index);
    }
    public function getPoints_1($frame) {
        return $this->currentPoints[$frame];
    }
    public function setPoints_1($currentPoints) {
        $this->currentPoints = $currentPoints;
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1(\count($currentPoints));
    }
    public function getBasicColorP_0() {
        return parent::getBasicColorP_0();
    }
}

\org\allbinary\animation\VectorAnimation::jclinit();

