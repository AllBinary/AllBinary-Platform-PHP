<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\compound;

class SimultaneousCompoundRotationAnimation extends \org\allbinary\animation\RotationAnimation {
    public $animationInterfaceArray = null;
    public static $jci_SimultaneousCompoundRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_SimultaneousCompoundRotationAnimation) {
            return;
        }
        self::$jci_SimultaneousCompoundRotationAnimation = true;
    }

    public function initFields_SimultaneousCompoundRotationAnimation() {
        return $this;
    }
    public function jinit_SimultaneousCompoundRotationAnimation_2($animationInterfaceArray, $animationBehavior) {
        $this->jinit_RotationAnimation_3(\org\allbinary\math\AngleInfo::getInstance_1(\org\allbinary\math\AngleFactory::getInstance_0()->QUARTER_TOTAL_ANGLE), \org\allbinary\util\CircularIndexUtil::createInstance_1(4), $animationBehavior);
        $this->initFields_SimultaneousCompoundRotationAnimation();
        $this->animationInterfaceArray = $animationInterfaceArray;
        return $this;
    }
    public function setFrame_1($frameIndex) {
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterfaceArray[$index]->setFrame_1($frameIndex);
        }
    }
    public function getFrame_0() {
        return $this->animationInterfaceArray[0]->getFrame_0();
    }
    public function getAnimationSize_0() {
        return $this->animationInterfaceArray[0]->getAnimationSize_0();
    }
    public function getSize_0() {
        return $this->animationInterfaceArray[0]->getSize_0();
    }
    public function previousFrame_0() {
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterfaceArray[$index]->previousFrame_0();
        }
    }
    public function nextFrame_0() {
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterfaceArray[$index]->nextFrame_0();
        }
    }
    public function previousRotation_0() {
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterfaceArray[$index]->previousRotation_0();
        }
    }
    public function nextRotation_0() {
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterfaceArray[$index]->nextRotation_0();
        }
    }
    public function setSequence_1($sequence) {
    }
    public function getSequence_0() {
        return \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0();
    }
    public function paintXY_3($graphics, $x, $y) {
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterfaceArray[$index]->paintXY_3($graphics, $x, $y);
        }
    }
    public function paintThreedXYZ_4($graphics, $x, $y, $z) {
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterfaceArray[$index]->paintThreedXYZ_4($graphics, $x, $y, $z);
        }
    }
    public function setFrameByDirection_1($direction) {
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterfaceArray[$index]->setFrameByDirection_1($direction);
        }
    }
    public function setFrameToAngle_1($angle) {
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterfaceArray[$index]->setFrameToAngle_1($angle);
        }
    }
    public function adjustFrameToAngle_1($newAngle) {
        $this->adjustFrame_1($newAngle->getValue_0());
    }
    public function adjustFrame_1($angle) {
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterfaceArray[$index]->adjustFrame_1($angle);
        }
    }
    public function getAngleInfoP_0() {
        return $this->animationInterfaceArray[0]->getAngleInfoP_0();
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

\org\allbinary\animation\compound\SimultaneousCompoundRotationAnimation::jclinit();

