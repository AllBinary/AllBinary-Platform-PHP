<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\compound;

class CompoundIndexedAnimation extends \org\allbinary\animation\IndexedAnimation implements \org\allbinary\animation\compound\CompoundAnimationInterface {
    public $circularIndexUtil = null;
    public $animationInterfaceArray = null;
    public static $jci_CompoundIndexedAnimation = false;

    public static function jclinit() {
        if (self::$jci_CompoundIndexedAnimation) {
            return;
        }
        self::$jci_CompoundIndexedAnimation = true;
    }

    public function initFields_CompoundIndexedAnimation() {
        return $this;
    }
    public function jinit_CompoundIndexedAnimation_2($animationInterfaceArray, $animationBehavior) {
        $this->jinit_IndexedAnimation_1($animationBehavior);
        $this->initFields_CompoundIndexedAnimation();
        $this->animationInterfaceArray = $animationInterfaceArray;
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstance_1(\count($this->animationInterfaceArray));
        return $this;
    }
    public function setFrame_1($index) {
        $indexedAnimation = $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()];
        $indexedAnimation->setFrame_1($index);
    }
    public function getFrame_0() {
        $indexedAnimation = $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()];
        return $indexedAnimation->getFrame_0();
    }
    public function getSize_0() {
        $indexedAnimation = $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()];
        return $indexedAnimation->getSize_0();
    }
    public function previousFrame_0() {
        $indexedAnimation = $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()];
        $indexedAnimation->previousFrame_0();
    }
    public function setSequence_1($sequence) {
    }
    public function getSequence_0() {
        return \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0();
    }
    public function nextFrame_0() {
        $this->animationInterfaceArray[$this->circularIndexUtil->getIndex_0()]->nextFrame_0();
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

\org\allbinary\animation\compound\CompoundIndexedAnimation::jclinit();

