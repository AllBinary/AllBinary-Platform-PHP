<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture\observer;

class MotionGestureEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $motionGesture = null;
    public $id = 0;
    public $previousPoint = null;
    public $currentPoint = null;
    public $commonLabels = null;
    public static $jci_MotionGestureEvent = false;
    public static $PREVIOUS = ' Previous: ';
    public static $HASHCODE = ' hashcode: ';

    public static function jclinit() {
        if (self::$jci_MotionGestureEvent) {
            return;
        }
        self::$jci_MotionGestureEvent = true;
    }

    public function initFields_MotionGestureEvent() {
        $this->motionGesture = \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->NO_MOTION;
        $this->previousPoint = \org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO;
        $this->currentPoint = \org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO;
        $this->commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        return $this;
    }
    public function jinit_MotionGestureEvent_3($source, $id, $motionGesture) {
        $this->jinit_AllBinaryEventObject_1($source);
        $this->initFields_MotionGestureEvent();
        $this->id = $id;
        $this->setMotionGesture_1($motionGesture);
        return $this;
    }
    public function getMotionGesture_0() {
        return $this->motionGesture;
    }
    public function setMotionGesture_1($motionGesture) {
        $this->motionGesture = $motionGesture;
    }
    public function getPreviousPoint_0() {
        return $this->previousPoint;
    }
    public function setPreviousPoint_1($previousPoint) {
        $this->previousPoint = $previousPoint;
    }
    public function getCurrentPoint_0() {
        return $this->currentPoint;
    }
    public function setCurrentPoint_1($currentPoint) {
        $this->currentPoint = $currentPoint;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $stringBuffer->append_1($stringUtil->toString_1($this->motionGesture));
        $stringBuffer->append_1($this->commonLabels->CURRENT);
        $stringBuffer->append_1($stringUtil->toString_1($this->currentPoint));
        $stringBuffer->append_1(self::$PREVIOUS);
        $stringBuffer->append_1($stringUtil->toString_1($this->previousPoint));
        $stringBuffer->append_1(self::$HASHCODE);
        $stringBuffer->appendint_1(\org\allbinary\TsUtil::getInstance_0()->hashCode_1($this));
        return $stringBuffer->toString_0();
    }
    public function getId_0() {
        return $this->id;
    }
}

\org\allbinary\input\motion\gesture\observer\MotionGestureEvent::jclinit();

