<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\caption;

class CaptionIndexedAnimation extends \org\allbinary\animation\IndexedAnimation {
    public $animationInterface = null;
    public $movieIndexedAnimationInterface = null;
    public $captionDx = 0;
    public $captionDy = 0;
    public $dx = 0;
    public $dy = 0;
    public $time = 0;
    public $END_EVENT = null;
    public $timeDelayHelper = null;
    public $player = null;
    public static $jci_CaptionIndexedAnimation = false;

    public static function jclinit() {
        if (self::$jci_CaptionIndexedAnimation) {
            return;
        }
        self::$jci_CaptionIndexedAnimation = true;
    }

    public function initFields_CaptionIndexedAnimation() {
        return $this;
    }
    public function jinit_CaptionIndexedAnimation_9($animationInterface, $movieIndexedAnimationInterface, $player, $captionDx, $captionDy, $dx, $dy, $time, $animationBehavior) {
        $this->jinit_IndexedAnimation_1($animationBehavior);
        $this->initFields_CaptionIndexedAnimation();
        $this->animationInterface = $animationInterface;
        $this->movieIndexedAnimationInterface = $movieIndexedAnimationInterface;
        $this->captionDx = $captionDx;
        $this->captionDy = $captionDy;
        $this->dx = $dx;
        $this->dy = $dy;
        $this->time = $time;
        $this->END_EVENT = (new \org\allbinary\logic\util\event\AllBinaryEventObject())->jinit_AllBinaryEventObject_1($this);
        $timePerFrame = \JR::idiv($this->time, $this->getSize_0());
        $this->timeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1($timePerFrame);
        $this->player = $player;
        $this->player->start_0();
        return $this;
    }
    public function nextFrame_0() {
        if ($this->timeDelayHelper->isTime_1(\org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0()->startTime)) {
            $this->movieIndexedAnimationInterface->nextFrame_0();
        }
        if ($this->isLastFrame_0()) {
            \org\allbinary\animation\AnimationEventHandler::getInstance_0()->fireEvent_1($this->END_EVENT);
        }
    }
    public function isLastFrame_0() {
        if (($this->movieIndexedAnimationInterface->getFrame_0() == \JR::i32($this->getSize_0() - 1))) {
            return true;
        } else {
            return false;
        }
    }
    public function previousFrame_0() {
        $this->movieIndexedAnimationInterface->previousFrame_0();
    }
    public function setFrame_1($index) {
        $this->movieIndexedAnimationInterface->setFrame_1($index);
    }
    public function getFrame_0() {
        return $this->movieIndexedAnimationInterface->getFrame_0();
    }
    public function getSize_0() {
        return $this->movieIndexedAnimationInterface->getSize_0();
    }
    public function setSequence_1($sequence) {
    }
    public function getSequence_0() {
        return \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0();
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->animationInterface->paintXY_3($graphics, \JR::i32($x + $this->captionDx), \JR::i32($y + $this->captionDy));
        $this->movieIndexedAnimationInterface->paintXY_3($graphics, \JR::i32(\JR::i32($x + $this->captionDx) + $this->dx), \JR::i32(\JR::i32($y + $this->captionDy) + $this->dy));
    }
    public function paintThreedXYZ_4($graphics, $x, $y, $z) {
        $this->animationInterface->paintThreedXYZ_4($graphics, \JR::i32($x + $this->captionDx), \JR::i32($y + $this->captionDy), $z);
        $this->movieIndexedAnimationInterface->paintThreedXYZ_4($graphics, \JR::i32(\JR::i32($x + $this->captionDx) + $this->dx), \JR::i32(\JR::i32($y + $this->captionDy) + $this->dy), $z);
    }
}

\org\allbinary\animation\caption\CaptionIndexedAnimation::jclinit();

