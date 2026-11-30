<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture\observer;

class MotionEventCircularPool extends \java\lang\Object_ {
    public $MIN = 0;
    public $eventPool = null;
    public static $jci_MotionEventCircularPool = false;

    public static function jclinit() {
        if (self::$jci_MotionEventCircularPool) {
            return;
        }
        self::$jci_MotionEventCircularPool = true;
    }

    public function initFields_MotionEventCircularPool() {
        $this->MIN = \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->LAST_MOTION->getId_0();
        $this->eventPool = (new \org\allbinary\logic\util\event\AllBinaryEventCircularPool())->jinit_AllBinaryEventCircularPool_1(\JR::i32((\JR::i32(\org\allbinary\game\input\InputFactory::getInstance_0()->MAX - 1)) - $this->MIN));
        return $this;
    }
    public static function createPool_1($id) {
        return (new \org\allbinary\input\motion\gesture\observer\MotionEventCircularPool())->jinit_MotionEventCircularPool_1($id);
    }
    public function jinit_MotionEventCircularPool_1($id) {
        $this->jinit_Object_0();
        $this->initFields_MotionEventCircularPool();
        $this->eventPool->initAllBinaryEventCircularPool_1((new \org\allbinary\input\motion\gesture\observer\MotionEventFactory())->jinit_MotionEventFactory_2($this->eventPool, $id));
        return $this;
    }
    public function getInstance_1($motionGestureInput) {
        return $this->eventPool->getInstance_1(\JR::i32($motionGestureInput->getId_0() - $this->MIN));
    }
}

\org\allbinary\input\motion\gesture\observer\MotionEventCircularPool::jclinit();

