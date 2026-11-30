<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\compound;

class SimultaneousCompoundIndexedAnimation extends \org\allbinary\animation\IndexedAnimation {
    public $animationInterfaceArray = null;
    public static $jci_SimultaneousCompoundIndexedAnimation = false;

    public static function jclinit() {
        if (self::$jci_SimultaneousCompoundIndexedAnimation) {
            return;
        }
        self::$jci_SimultaneousCompoundIndexedAnimation = true;
    }

    public function initFields_SimultaneousCompoundIndexedAnimation() {
        return $this;
    }
    public function jinit_SimultaneousCompoundIndexedAnimation_2($animationInterfaceArray, $animationBehavior) {
        $this->jinit_IndexedAnimation_1($animationBehavior);
        $this->initFields_SimultaneousCompoundIndexedAnimation();
        $this->animationInterfaceArray = $animationInterfaceArray;
        return $this;
    }
    public function setFrame_1($frameIndex) {
        $indexedAnimation = null;
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $indexedAnimation = $this->animationInterfaceArray[$index];
            $indexedAnimation->setFrame_1($frameIndex);
        }
    }
    public function getFrame_0() {
        $indexedAnimation = $this->animationInterfaceArray[0];
        return $indexedAnimation->getFrame_0();
    }
    public function getSize_0() {
        $indexedAnimation = $this->animationInterfaceArray[0];
        return $indexedAnimation->getSize_0();
    }
    public function previousFrame_0() {
        $indexedAnimation = null;
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $indexedAnimation = $this->animationInterfaceArray[$index];
            $indexedAnimation->previousFrame_0();
        }
    }
    public function setSequence_1($sequence) {
    }
    public function getSequence_0() {
        return \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0();
    }
    public function nextFrame_0() {
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterfaceArray[$index]->nextFrame_0();
        }
    }
    public function paintXY_3($graphics, $x, $y) {
        $size = \count($this->animationInterfaceArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->animationInterfaceArray[$index]->paintXY_3($graphics, $x, $y);
        }
    }
    public function paintThreedXYZ_4($graphics, $x, $y, $z) {
        $size = \count($this->animationInterfaceArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->animationInterfaceArray[$index]->paintThreedXYZ_4($graphics, $x, $y, $z);
        }
    }
    public function getAnimationInterfaceArray_0() {
        return $this->animationInterfaceArray;
    }
    public function setAnimationInterfaceArray_1($animationInterfaceArray) {
        $this->animationInterfaceArray = $animationInterfaceArray;
    }
}

\org\allbinary\animation\compound\SimultaneousCompoundIndexedAnimation::jclinit();

