<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\robot;

class NullInputRobot extends \org\allbinary\input\automation\AbstractInputRobot implements \org\allbinary\input\automation\robot\InputRobotInterface {
    public $logUtil = null;
    public static $jci_NullInputRobot = false;
    public static $LIBRARY_NAME = 'null';
    public static $NAME = 'NULL';

    public static function jclinit() {
        if (self::$jci_NullInputRobot) {
            return;
        }
        self::$jci_NullInputRobot = true;
    }

    public function initFields_NullInputRobot() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_NullInputRobot_0() {
        $this->jinit_AbstractInputRobot_1(null);
        $this->initFields_NullInputRobot();
        return $this;
    }
    public function getName_0() {
        return self::$NAME;
    }
    public function getHelpSet_0() {
        return null;
    }
    public function getMousePoint_0() {
        return \org\allbinary\input\automation\PointFactory::getInstance_2(0, 0);
    }
    public function keyPress_1($keycode) {
        $this->logUtil->putF_3(('KeyCode: ' . \JR::str($keycode)), $this, 'keyPress');
    }
    public function keyRelease_1($keycode) {
        $this->logUtil->putF_3(('KeyCode: ' . \JR::str($keycode)), $this, 'keyRelease');
    }
    public function mouseMove_2($x, $y) {
        $this->logUtil->putF_3(((('X: ' . \JR::str($x)) . ' Y: ') . \JR::str($y)), $this, 'mouseMove');
    }
    public function mousePress_1($buttons) {
        $this->logUtil->putF_3(('Buttons: ' . \JR::str($buttons)), $this, 'mousePress');
    }
    public function mouseRelease_1($buttons) {
        $this->logUtil->putF_3(('Buttons: ' . \JR::str($buttons)), $this, 'mouseRelease');
    }
    public function createScreenCapture_1($screenRect) {
        return null;
    }
    public function delay_1($ms) {
    }
    public function getAutoDelay_0() {
        return -1;
    }
    public function getPixelColor_2($x, $y) {
        return null;
    }
    public function isAutoWaitForIdle_0() {
        return false;
    }
    public function mouseWheel_1($wheelAmt) {
    }
    public function setAutoDelay_1($ms) {
    }
    public function setAutoWaitForIdle_1($isOn) {
    }
    public function toString_0() {
        return 'DirectXWindowsInputRobot';
    }
    public function waitForIdle_0() {
    }
    public function mouseMove_1($point) {
        parent::mouseMove_1($point);
    }
    public function mouseMoveToTarget_1($rectangle) {
        parent::mouseMoveToTarget_1($rectangle);
    }
    public function mouseMoveToTarget_3($rectangle, $x, $y) {
        parent::mouseMoveToTarget_3($rectangle, $x, $y);
    }
}

\org\allbinary\input\automation\robot\NullInputRobot::jclinit();

