<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation;

class AbstractInputRobot extends \java\lang\Object_ {
    public $logUtil = null;
    public $helpSet = null;
    public static $jci_AbstractInputRobot = false;

    public static function jclinit() {
        if (self::$jci_AbstractInputRobot) {
            return;
        }
        self::$jci_AbstractInputRobot = true;
    }

    public function initFields_AbstractInputRobot() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AbstractInputRobot_1($helpSet) {
        $this->jinit_Object_0();
        $this->initFields_AbstractInputRobot();
        $this->setHelpSet_1($helpSet);
        return $this;
    }
    public function getHelpSet_0() {
        return $this->helpSet;
    }
    public function mouseMove_1($point) {
        $this->mouseMove_2($point->x, $point->y);
        $this->logUtil->putF_3(((('Moved Mouse To: x: ' . ($point->x)) . ' y: ') . ($point->y)), $this, 'moveMouse');
    }
    public function mouseMoveToTarget_3($rectangle, $x, $y) {
        $point = \org\allbinary\input\automation\PointHelper::getCenterPoint_1($rectangle);
        $this->mouseMove_2(\JR::arith('PLUS', $point->x, $x), \JR::arith('PLUS', $point->y, $y));
        $this->logUtil->putF_3(((((('Moved Mouse To: x: ' . ($point->x)) . ' y: ') . ($point->y)) . ' in the middle of: ') . \JR::str($rectangle)), $this, 'moveMouseToTarget');
    }
    public function mouseMoveToTarget_1($rectangle) {
        $this->mouseMoveToTarget_3($rectangle, 0, 0);
    }
    public function mouseMove_2($x, $y) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setHelpSet_1($helpSet) {
        $this->helpSet = $helpSet;
    }
}

\org\allbinary\input\automation\AbstractInputRobot::jclinit();

