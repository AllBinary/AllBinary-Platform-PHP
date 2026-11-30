<?php
// Generated Code Do Not Modify
namespace org\allbinary\math;

class AngleIncrementInfo extends \java\lang\Object_ {
    public $angleIncrement = 0;
    public $DOWN_FRAME = null;
    public $UP_FRAME = null;
    public $LEFT_FRAME = null;
    public $RIGHT_FRAME = null;
    public $frameUtil = null;
    public static $jci_AngleIncrementInfo = false;
    public static $INCREMENT = 'Inc: ';

    public static function jclinit() {
        if (self::$jci_AngleIncrementInfo) {
            return;
        }
        self::$jci_AngleIncrementInfo = true;
    }

    public function initFields_AngleIncrementInfo() {
        $this->frameUtil = \org\allbinary\math\FrameUtil::getInstance_0();
        return $this;
    }
    public function jinit_AngleIncrementInfo_1($angleIncrement) {
        $this->jinit_Object_0();
        $this->initFields_AngleIncrementInfo();
        $this->angleIncrement = $angleIncrement;
        $angleFactory = \org\allbinary\math\AngleFactory::getInstance_0();
        $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
        $this->DOWN_FRAME = $smallIntegerSingletonFactory->getAt_1(\JR::idiv($angleFactory->DOWN->getValue_0(), $this->angleIncrement));
        $this->UP_FRAME = $smallIntegerSingletonFactory->getAt_1($angleFactory->UP->getValue_0());
        $this->LEFT_FRAME = $smallIntegerSingletonFactory->getAt_1(\JR::idiv($angleFactory->LEFT->getValue_0(), $this->angleIncrement));
        $this->RIGHT_FRAME = $smallIntegerSingletonFactory->getAt_1(\JR::idiv($angleFactory->RIGHT->getValue_0(), $this->angleIncrement));
        return $this;
    }
    public function getFrameAngle_1($frame) {
        return $this->frameUtil->getFrameAngle_2($frame, $this->angleIncrement);
    }
    public function getAngleIncrement_0() {
        return $this->angleIncrement;
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(self::$INCREMENT)->appendshort_1($this->angleIncrement)->toString_0();
    }
    public function getClosestGeneralDirection_1($angle) {
        $closestDirection = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(360);
        if ((\JR::i32(\JN::intValue_0($this->UP_FRAME) - $angle) < \JR::i32(\JN::intValue_0($closestDirection) - $angle))) {
            $closestDirection = $this->UP_FRAME;
        }
        if ((\JR::i32(\JN::intValue_0($this->DOWN_FRAME) - $angle) < \JR::i32(\JN::intValue_0($closestDirection) - $angle))) {
            $closestDirection = $this->DOWN_FRAME;
        }
        if ((\JR::i32(\JN::intValue_0($this->LEFT_FRAME) - $angle) < \JR::i32(\JN::intValue_0($closestDirection) - $angle))) {
            $closestDirection = $this->LEFT_FRAME;
        }
        if ((\JR::i32(\JN::intValue_0($this->RIGHT_FRAME) - $angle) < \JR::i32(\JN::intValue_0($closestDirection) - $angle))) {
            $closestDirection = $this->RIGHT_FRAME;
        }
        return \JN::intValue_0($closestDirection);
    }
}

\org\allbinary\math\AngleIncrementInfo::jclinit();

