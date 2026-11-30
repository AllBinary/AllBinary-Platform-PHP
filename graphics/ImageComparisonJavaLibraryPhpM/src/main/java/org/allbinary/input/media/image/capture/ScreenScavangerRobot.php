<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\media\image\capture;

class ScreenScavangerRobot extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_ScreenScavangerRobot = false;

    public static function jclinit() {
        if (self::$jci_ScreenScavangerRobot) {
            return;
        }
        self::$jci_ScreenScavangerRobot = true;
    }

    public function initFields_ScreenScavangerRobot() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_ScreenScavangerRobot_0() {
        $this->jinit_Object_0();
        $this->initFields_ScreenScavangerRobot();
        return $this;
    }
    public function getScreenAsBufferedImages_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'getScreenAsBufferedImages');
        $dimScreenSize = \java\awt\Toolkit::getDefaultToolkit_0()->getScreenSize_0();
        $rectScreenSize = (new \java\awt\Rectangle())->jinit_Rectangle_1($dimScreenSize);
        $robotHashtable = \org\allbinary\input\automation\robot\InputRobotFactory::getInstance_0()->get_0();
        $bufferedImageArray = \JR::newArray(1, null);
        $index = 0;
        $inputRobotInterface = $robotHashtable->get_1('Java Robot');
        $bufferedImageArray[$index] = $inputRobotInterface->createScreenCapture_1($rectScreenSize);
        $this->logUtil->putF_3('Finish', $this, 'getScreenAsBufferedImages');
        return $bufferedImageArray;
    }
}

\org\allbinary\input\media\image\capture\ScreenScavangerRobot::jclinit();

