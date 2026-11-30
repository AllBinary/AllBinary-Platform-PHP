<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module;

class AbstractInputAutomationWorker extends \java\lang\Object_ implements \org\allbinary\thread\RunnableInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $index = 0;
    public $running = false;
    public $inputAutomationActionInterface = null;
    public $captureWorkerInterface = null;
    public $imageComparisonWorker = null;
    public $motionRectanglesWorker = null;
    public $captureThread = null;
    public static $jci_AbstractInputAutomationWorker = false;

    public static function jclinit() {
        if (self::$jci_AbstractInputAutomationWorker) {
            return;
        }
        self::$jci_AbstractInputAutomationWorker = true;
    }

    public function initFields_AbstractInputAutomationWorker() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_AbstractInputAutomationWorker_1($inputAutomationActionInterface) {
        $this->jinit_Object_0();
        $this->initFields_AbstractInputAutomationWorker();
        return $this;
    }
    public function setThread_1($thread) {
    }
    public function isRunning_0() {
        return $this->running;
    }
    public function setRunning_1($running) {
        $this->running = $running;
    }
    public function isAnyDataWorkerRunning_0() {
        if ((($this->captureThread !== null) && (((($this->captureThread->isAlive_0() || $this->getCaptureWorker_0()->isRunning_0()) || $this->getMotionRectanglesWorker_0()->isRunning_0()) || $this->getImageComparisonWorker_0()->isRunning_0())))) {
            return true;
        }
        return false;
    }
    public function startDataWorkers_0() {
        if ((!$this->isAnyDataWorkerRunning_0())) {
            $this->captureThread = (new \java\lang\Thread())->jinit_Thread_1($this->getCaptureWorker_0());
            $this->logUtil->putF_3(('Starting CaptureWorkers - Need more images - Thread State: ' . \JR::s(\JV::toString_0($this->captureThread->getState_0()))), $this, 'startCaptureWorkers');
            $this->captureThread->start_0();
        }
    }
    public function waitForDataWorkers_0() {
        while ($this->isAnyDataWorkerRunning_0()) {
            $this->logUtil->putF_3('Waiting', $this, $this->commonStrings->RUN);
            \java\lang\Thread::sleep_1(250);
        }
    }
    public function stopDataWorkers_0() {
        $this->getCaptureWorker_0()->setRunning_1(false);
    }
    public function process_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function run_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->RUN);
            $this->setRunning_1(true);
            $timeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(1000);
            while ($this->isRunning_0()) {
                $timeHelper->setStartTimeTNT_0();
                $this->process_0();
                $this->index = \JR::ladd($this->index, +1);
                $this->logUtil->putF_3((((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->ELAPSED) . ($timeHelper->getElapsedTNT_0())) . ' Index: ') . ($this->index)), $this, $this->commonStrings->RUN);
            }
            $this->stopDataWorkers_0();
            $this->waitForDataWorkers_0();
            $this->logUtil->putF_3($this->commonStrings->END, $this, $this->commonStrings->RUN);
        } catch (\Throwable $jxN71218) {
            $jcN71218 = \JR::caught($jxN71218);
            if (($jcN71218 instanceof \java\lang\Exception)) {
                $e = $jcN71218;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN71218;
            }
        }
    }
    public function getInputAutomationActionInterface_0() {
        return $this->inputAutomationActionInterface;
    }
    public function setInputAutomationActionInterface_1($inputAutomationActionInterface) {
        $this->inputAutomationActionInterface = $inputAutomationActionInterface;
    }
    public function getCaptureWorker_0() {
        return $this->captureWorkerInterface;
    }
    public function setCaptureWorker_1($captureWorkerInterface) {
        $this->captureWorkerInterface = $captureWorkerInterface;
    }
    public function getImageComparisonWorker_0() {
        return $this->imageComparisonWorker;
    }
    public function setImageComparisonWorker_1($imageComparisonWorker) {
        $this->imageComparisonWorker = $imageComparisonWorker;
    }
    public function getMotionRectanglesWorker_0() {
        return $this->motionRectanglesWorker;
    }
    public function setMotionRectanglesWorker_1($motionRectanglesWorker) {
        $this->motionRectanglesWorker = $motionRectanglesWorker;
    }
}

\org\allbinary\input\automation\module\AbstractInputAutomationWorker::jclinit();

