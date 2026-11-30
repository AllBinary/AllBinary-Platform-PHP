<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\media\image\capture;

class SaveCapturedImageWorker extends \org\allbinary\logic\util\event\handler\BasicEventHandler implements \org\allbinary\input\media\image\capture\CapturedImageWorkerResultsListener {
    public $logUtil = null;
    public $commonStrings = null;
    public $running = false;
    public $capturedImageWorkerResultsEventVector = null;
    public static $jci_SaveCapturedImageWorker = false;

    public static function jclinit() {
        if (self::$jci_SaveCapturedImageWorker) {
            return;
        }
        self::$jci_SaveCapturedImageWorker = true;
    }

    public function initFields_SaveCapturedImageWorker() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->capturedImageWorkerResultsEventVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_SaveCapturedImageWorker_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_SaveCapturedImageWorker();
        return $this;
    }
    public function isRunning_0() {
        return $this->running;
    }
    public function setRunning_1($running) {
        $this->running = $running;
    }
    public function onCaptureEvent_1($capturedImageEvent) {
        $this->capturedImageWorkerResultsEventVector->add_1($capturedImageEvent);
        $this->run_0();
    }
    public function onEvent_1($allBinaryEventObject) {
        $this->onCaptureEvent_1($allBinaryEventObject);
    }
    public function run_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->RUN);
            $this->setRunning_1(true);
            $timeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(1000);
            $timeHelper->setStartTimeTNT_0();
            $capturedImageWorkerResultsEvent = ($this->capturedImageWorkerResultsEventVector->get_1(0));
            $screenBufferedImage = $capturedImageWorkerResultsEvent->getBufferedImage_0();
            (new \org\allbinary\input\media\image\capture\CapturedImageInputOutput())->jinit_CapturedImageInputOutput_0()->save_2($screenBufferedImage, $capturedImageWorkerResultsEvent->getFrame_0());
            $this->capturedImageWorkerResultsEventVector->remove_1($capturedImageWorkerResultsEvent);
            $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->ELAPSED) . ($timeHelper->getElapsedTNT_0())), $this, $this->commonStrings->RUN);
            $this->setRunning_1(false);
            $this->logUtil->putF_3($this->commonStrings->END, $this, $this->commonStrings->RUN);
        } catch (\Throwable $jxN69818) {
            $jcN69818 = \JR::caught($jxN69818);
            if (($jcN69818 instanceof \java\lang\Exception)) {
                $e = $jcN69818;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN69818;
            }
        }
    }
}

\org\allbinary\input\media\image\capture\SaveCapturedImageWorker::jclinit();

