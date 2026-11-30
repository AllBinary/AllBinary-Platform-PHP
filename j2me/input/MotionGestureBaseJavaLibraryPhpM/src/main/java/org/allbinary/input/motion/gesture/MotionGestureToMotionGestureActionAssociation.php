<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture;

class MotionGestureToMotionGestureActionAssociation extends \java\lang\Object_ {
    public $list = null;
    public $motionGestureAction = null;
    public static $jci_MotionGestureToMotionGestureActionAssociation = false;

    public static function jclinit() {
        if (self::$jci_MotionGestureToMotionGestureActionAssociation) {
            return;
        }
        self::$jci_MotionGestureToMotionGestureActionAssociation = true;
    }

    public function initFields_MotionGestureToMotionGestureActionAssociation() {
        return $this;
    }
    public function jinit_MotionGestureToMotionGestureActionAssociation_2($list, $commandAction) {
        $this->jinit_Object_0();
        $this->initFields_MotionGestureToMotionGestureActionAssociation();
        $this->list = $list;
        $this->motionGestureAction = $commandAction;
        return $this;
    }
    public function getMotionGesture_0() {
        return $this->list;
    }
    public function setMotionGestures_1($list) {
        $this->list = $list;
    }
    public function getCommandAction_0() {
        return $this->motionGestureAction;
    }
    public function setMotionGestureAction_1($commandAction) {
        $this->motionGestureAction = $commandAction;
    }
    public function isMotionGestureArrayEquals_1($aList) {
        $size = $aList->size_0();
        if (($this->list->size_0() != $size)) {
            return false;
        }
        $i = \JR::i32($size - 1);
        for (; ($i >= 0); $i = \JR::i32($i - 1)) {
            if ((!\JR::same($aList->objectArray[$i], $this->list->objectArray[$i]))) {
                return false;
            }
        }
        return true;
    }
}

\org\allbinary\input\motion\gesture\MotionGestureToMotionGestureActionAssociation::jclinit();

