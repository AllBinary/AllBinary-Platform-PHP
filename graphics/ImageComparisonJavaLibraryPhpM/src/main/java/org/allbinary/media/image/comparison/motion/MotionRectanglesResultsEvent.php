<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\motion;

class MotionRectanglesResultsEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $frame = null;
    public $motionRectangles = null;
    public static $jci_MotionRectanglesResultsEvent = false;

    public static function jclinit() {
        if (self::$jci_MotionRectanglesResultsEvent) {
            return;
        }
        self::$jci_MotionRectanglesResultsEvent = true;
    }

    public function initFields_MotionRectanglesResultsEvent() {
        return $this;
    }
    public function jinit_MotionRectanglesResultsEvent_3($anyType, $frame, $motionRectangles) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_MotionRectanglesResultsEvent();
        $this->frame = $frame;
        $this->setMotionRectangles_1($motionRectangles);
        return $this;
    }
    public function getMotionRectangles_0() {
        return $this->motionRectangles;
    }
    public function setMotionRectangles_1($motionRectangles) {
        $this->motionRectangles = $motionRectangles;
    }
    public function getFrame_0() {
        return $this->frame;
    }
}

\org\allbinary\media\image\comparison\motion\MotionRectanglesResultsEvent::jclinit();

