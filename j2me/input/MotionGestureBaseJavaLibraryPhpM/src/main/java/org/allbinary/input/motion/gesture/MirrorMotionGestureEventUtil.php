<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture;

class MirrorMotionGestureEventUtil extends \java\lang\Object_ {
    public $motionEventCircularPool = null;
    public static $jci_MirrorMotionGestureEventUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MirrorMotionGestureEventUtil) {
            return;
        }
        self::$jci_MirrorMotionGestureEventUtil = true;
        self::$instance = (new \org\allbinary\input\motion\gesture\MirrorMotionGestureEventUtil())->jinit_MirrorMotionGestureEventUtil_0();
    }

    public function initFields_MirrorMotionGestureEventUtil() {
        return $this;
    }
    public function jinit_MirrorMotionGestureEventUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_MirrorMotionGestureEventUtil();
        $this->motionEventCircularPool = \org\allbinary\input\motion\gesture\observer\MotionEventCircularPool::createPool_1(\java\lang\Integer::$MAX_VALUE);
        return $this;
    }
    public function mirrorVerticle_2($motionGestureEvent, $halfWidth) {
        $event = $this->motionEventCircularPool->getInstance_1($motionGestureEvent->getMotionGesture_0());
        $previousNewX = $this->getNewX_2($motionGestureEvent->getPreviousPoint_0()->getX_0(), $halfWidth);
        $currentNewX = $this->getNewX_2($motionGestureEvent->getCurrentPoint_0()->getX_0(), $halfWidth);
        $pointFactory = \org\allbinary\graphics\PointFactory::getInstance_0();
        $mirroredPreviousPoint = $pointFactory->createXY_2($previousNewX, $motionGestureEvent->getPreviousPoint_0()->getY_0());
        $mirroredCurrentPoint = $pointFactory->createXY_2($currentNewX, $motionGestureEvent->getCurrentPoint_0()->getY_0());
        $event->setPreviousPoint_1($mirroredPreviousPoint);
        $event->setCurrentPoint_1($mirroredCurrentPoint);
        return $event;
    }
    public function getNewX_2($x, $halfWidth) {
        $newX = 0;
        if (($x > $halfWidth)) {
            $newX = \JR::i32($halfWidth - (\JR::i32($x - $halfWidth)));
        } else {
            $newX = \JR::i32($halfWidth + (\JR::i32($halfWidth - $x)));
        }
        return $newX;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\input\motion\gesture\MirrorMotionGestureEventUtil::jclinit();

