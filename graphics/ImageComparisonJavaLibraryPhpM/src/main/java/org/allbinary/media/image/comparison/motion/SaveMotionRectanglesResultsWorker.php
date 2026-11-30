<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\motion;

class SaveMotionRectanglesResultsWorker extends \java\lang\Object_ implements \org\allbinary\media\image\comparison\motion\MotionRectanglesResultsListener {
    public $logUtil = null;
    public $commonStrings = null;
    public $running = false;
    public $motionRectanglesVector = null;
    public static $jci_SaveMotionRectanglesResultsWorker = false;

    public static function jclinit() {
        if (self::$jci_SaveMotionRectanglesResultsWorker) {
            return;
        }
        self::$jci_SaveMotionRectanglesResultsWorker = true;
    }

    public function initFields_SaveMotionRectanglesResultsWorker() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_SaveMotionRectanglesResultsWorker_0() {
        $this->jinit_Object_0();
        $this->initFields_SaveMotionRectanglesResultsWorker();
        $this->motionRectanglesVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function getMotionRectanglesVector_0() {
        return $this->motionRectanglesVector;
    }
    public function onMotionRectanglesImageComparisonResultsEvent_1($motionRectanglesResultsEvent) {
        $this->getMotionRectanglesVector_0()->add_1($motionRectanglesResultsEvent);
        $this->run_0();
    }
    public function onEvent_1($allBinaryEventObject) {
        $this->onMotionRectanglesImageComparisonResultsEvent_1($allBinaryEventObject);
    }
    public function isRunning_0() {
        return $this->running;
    }
    public function setRunning_1($running) {
        $this->running = $running;
    }
    public function run_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->RUN);
            $this->setRunning_1(true);
            $timeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(1000);
            $timeHelper->setStartTimeTNT_0();
            $motionRectanglesResultsEvent = $this->getMotionRectanglesVector_0()->get_1(0);
            $motionRectangles = $motionRectanglesResultsEvent->getMotionRectangles_0();
            (new \org\allbinary\media\image\comparison\motion\MotionRectanglesImageInputOutput())->jinit_MotionRectanglesImageInputOutput_0()->save_2($motionRectangles, $motionRectanglesResultsEvent->getFrame_0());
            $this->getMotionRectanglesVector_0()->remove_1($motionRectangles);
            $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->ELAPSED) . ($timeHelper->getElapsedTNT_0())), $this, $this->commonStrings->RUN);
            $this->logUtil->putF_3($this->commonStrings->END, $this, $this->commonStrings->RUN);
        } catch (\Throwable $jxN69837) {
            $jcN69837 = \JR::caught($jxN69837);
            if (($jcN69837 instanceof \java\lang\Exception)) {
                $e = $jcN69837;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN69837;
            }
        }
    }
}

\org\allbinary\media\image\comparison\motion\SaveMotionRectanglesResultsWorker::jclinit();

