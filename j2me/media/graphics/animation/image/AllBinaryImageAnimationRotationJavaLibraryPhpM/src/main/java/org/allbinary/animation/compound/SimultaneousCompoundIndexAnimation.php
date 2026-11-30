<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\compound;

class SimultaneousCompoundIndexAnimation extends \org\allbinary\animation\IndexedAnimation {
    public $animationInterfaceArray = null;
    public static $jci_SimultaneousCompoundIndexAnimation = false;

    public static function jclinit() {
        if (self::$jci_SimultaneousCompoundIndexAnimation) {
            return;
        }
        self::$jci_SimultaneousCompoundIndexAnimation = true;
    }

    public function initFields_SimultaneousCompoundIndexAnimation() {
        return $this;
    }
    public function jinit_SimultaneousCompoundIndexAnimation_2($animationInterfaceArray, $animationBehavior) {
        $this->jinit_IndexedAnimation_1($animationBehavior);
        $this->initFields_SimultaneousCompoundIndexAnimation();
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
    public function set_1($gl) {
        $index = \count($this->animationInterfaceArray);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $this->animationInterfaceArray[$index]->set_1($gl);
        }
    }
    public function getAnimationInterfaceArray_0() {
        return $this->animationInterfaceArray;
    }
    public function setAnimationInterfaceArray_1($animationInterfaceArray) {
        $this->animationInterfaceArray = $animationInterfaceArray;
    }
}

\org\allbinary\animation\compound\SimultaneousCompoundIndexAnimation::jclinit();

