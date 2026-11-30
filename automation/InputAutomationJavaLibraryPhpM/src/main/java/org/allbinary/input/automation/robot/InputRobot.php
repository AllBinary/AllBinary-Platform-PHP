<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\robot;

class InputRobot extends \java\lang\Object_ implements \org\allbinary\input\automation\robot\InputRobotInterface {
    public $logUtil = null;
    public $robot = null;
    public static $jci_InputRobot = false;
    public static $NAME = 'Java Robot';

    public static function jclinit() {
        if (self::$jci_InputRobot) {
            return;
        }
        self::$jci_InputRobot = true;
    }

    public function initFields_InputRobot() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InputRobot_1($graphicsDevice) {
        $this->jinit_Object_0();
        $this->initFields_InputRobot();
        $this->robot = (new \org\allbinary\input\automation\robot\Robot())->jinit_Robot_1($graphicsDevice);
        return $this;
    }
    public function getName_0() {
        return self::$NAME;
    }
    public function getHelpSet_0() {
        return null;
    }
    public function getMousePoint_0() {
        $point = \org\allbinary\input\automation\robot\MouseInfo::getPointerInfo_0()->getLocation_0();
        return $point;
    }
    public function mouseMoveToTarget_3($rectangle, $x, $y) {
        $point = \org\allbinary\input\automation\PointHelper::getCenterPoint_1($rectangle);
        $this->robot->mouseMove_2(\JR::arith('PLUS', $point->x, $x), \JR::arith('PLUS', $point->y, $y));
        $message = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Moved Mouse To: x: ')->appendint_1($point->x)->append_1(' y: ')->appendint_1($point->y)->append_1(' in the middle of: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($rectangle))->toString_0();
        $this->logUtil->putF_3($message, $this, 'moveMouseToTarget');
    }
    public function mouseMove_1($point) {
        $this->mouseMove_2($point->x, $point->y);
    }
    public function mouseMove_2_int_int($x, $y) {
        $this->robot->mouseMove_2($x, $y);
        $message = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Moved Mouse To: x: ')->appendint_1($x)->append_1(' y: ')->appendint_1($y)->toString_0();
        $this->logUtil->putF_3($message, $this, 'moveMouse');
    }
    public function mouseMoveToTarget_1($rectangle) {
        $this->mouseMoveToTarget_3($rectangle, 0, 0);
    }
    public function createScreenCapture_1($screenRect) {
        return $this->robot->createScreenCapture_1($screenRect);
    }
    public function delay_1($ms) {
        $this->robot->delay_1($ms);
    }
    public function getAutoDelay_0() {
        return $this->robot->getAutoDelay_0();
    }
    public function getPixelColor_2($x, $y) {
        return $this->robot->getPixelColor_2($x, $y);
    }
    public function isAutoWaitForIdle_0() {
        return $this->robot->isAutoWaitForIdle_0();
    }
    public function keyPress_1($keycode) {
        $this->robot->keyPress_1($keycode);
    }
    public function keyRelease_1($keycode) {
        $this->robot->keyRelease_1($keycode);
    }
    public function mouseMove_2_Integer_Integer($x, $y) {
        $this->robot->mouseMove_2($x, $y);
    }
    public function mousePress_1($buttons) {
        $this->robot->mousePress_1($buttons);
    }
    public function mouseRelease_1($buttons) {
        $this->robot->mouseRelease_1($buttons);
    }
    public function mouseWheel_1($wheelAmt) {
        $this->robot->mouseWheel_1($wheelAmt);
    }
    public function setAutoDelay_1($ms) {
        $this->robot->setAutoDelay_1($ms);
    }
    public function setAutoWaitForIdle_1($isOn) {
        $this->robot->setAutoWaitForIdle_1($isOn);
    }
    public function toString_0() {
        return $this->robot->toString_0();
    }
    public function waitForIdle_0() {
        $this->robot->waitForIdle_0();
    }
    public function on_0() {
    }
    public function off_0() {
    }
    public function mouseMove_2($a1, $a2) {
        if (\JR::isInt($a1) && \JR::isInt($a2)) {
            return $this->mouseMove_2_int_int($a1, $a2);
        }
        if (\JR::isInt($a1) && \JR::isInt($a2)) {
            return $this->mouseMove_2_Integer_Integer($a1, $a2);
        }
        return $this->mouseMove_2_int_int($a1, $a2);
    }
}

\org\allbinary\input\automation\robot\InputRobot::jclinit();

