<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\compound;

class AutoCompoundRotationAnimation extends \org\allbinary\animation\RotationAnimation implements \org\allbinary\animation\compound\CompoundAnimationInterface {
    public $animationInterfaceArray = null;
    public static $jci_AutoCompoundRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_AutoCompoundRotationAnimation) {
            return;
        }
        self::$jci_AutoCompoundRotationAnimation = true;
    }

    public function initFields_AutoCompoundRotationAnimation() {
        return $this;
    }
    public function jinit_AutoCompoundRotationAnimation_2($animationInterfaceArray, $animationBehavior) {
        $this->jinit_RotationAnimation_3(\org\allbinary\math\AngleInfo::getInstance_1(\org\allbinary\math\AngleFactory::getInstance_0()->QUARTER_TOTAL_ANGLE), \org\allbinary\util\CircularIndexUtil::createInstance_1(4), $animationBehavior);
        $this->initFields_AutoCompoundRotationAnimation();
        $this->animationInterfaceArray = $animationInterfaceArray;
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1(\count($this->animationInterfaceArray));
        return $this;
    }
    public function setFrame_1($index) {
        $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->setFrame_1($index);
    }
    public function getFrame_0() {
        return $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->getFrame_0();
    }
    public function getAnimationSize_0() {
        return $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->getAnimationSize_0();
    }
    public function getSize_0() {
        return $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->getSize_0();
    }
    public function previousFrame_0() {
        $this->circularIndexUtil->previous_0();
        $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->previousFrame_0();
    }
    public function nextFrame_0() {
        $this->circularIndexUtil->next_0();
        $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->nextFrame_0();
    }
    public function previousRotation_0() {
        $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->previousRotation_0();
    }
    public function nextRotation_0() {
        $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->nextRotation_0();
    }
    public function setSequence_1($sequence) {
    }
    public function getSequence_0() {
        return \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0();
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->paintXY_3($graphics, $x, $y);
    }
    public function paintThreedXYZ_4($graphics, $x, $y, $z) {
        $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->paintThreedXYZ_4($graphics, $x, $y, $z);
    }
    public function getCurrentAnimation_0() {
        return $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()];
    }
    public function nextAnimation_0() {
        $frame = $this->getFrame_0();
        $this->circularIndexUtil->next_0();
        $this->setFrame_1($frame);
    }
    public function previousAnimation_0() {
        $frame = $this->getFrame_0();
        $this->circularIndexUtil->previous_0();
        $this->setFrame_1($frame);
    }
    public function setAnimation_1($index) {
        $frame = $this->getFrame_0();
        $this->circularIndexUtil->setIndex_1($index);
        $this->setFrame_1($frame);
    }
    public function setFrameByDirection_1($direction) {
        $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->setFrameByDirection_1($direction);
    }
    public function setFrameToAngle_1($angle) {
        $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->setFrameToAngle_1($angle);
    }
    public function adjustFrameToAngle_1($newAngle) {
        $this->adjustFrame_1($newAngle->getValue_0());
    }
    public function adjustFrame_1($angle) {
        $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->adjustFrame_1($angle);
    }
    public function getAngleInfoP_0() {
        return $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->getAngleInfoP_0();
    }
    public function getAnimationInterfaceArray_0() {
        return $this->animationInterfaceArray;
    }
    public function setAnimationInterfaceArray_1($animationInterfaceArray) {
        $this->animationInterfaceArray = $animationInterfaceArray;
    }
    public function set_1($gl) {
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterfaceArray[$index]->set_1($gl);
        }
    }
}

\org\allbinary\animation\compound\AutoCompoundRotationAnimation::jclinit();

