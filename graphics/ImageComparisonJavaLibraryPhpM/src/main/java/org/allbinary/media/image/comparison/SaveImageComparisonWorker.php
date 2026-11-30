<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison;

class SaveImageComparisonWorker extends \java\lang\Object_ implements \org\allbinary\media\image\comparison\ImageComparisonResultsListener {
    public $logUtil = null;
    public $commonStrings = null;
    public $running = false;
    public $imageComparisonInfoVector = null;
    public static $jci_SaveImageComparisonWorker = false;

    public static function jclinit() {
        if (self::$jci_SaveImageComparisonWorker) {
            return;
        }
        self::$jci_SaveImageComparisonWorker = true;
    }

    public function initFields_SaveImageComparisonWorker() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->imageComparisonInfoVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_SaveImageComparisonWorker_0() {
        $this->jinit_Object_0();
        $this->initFields_SaveImageComparisonWorker();
        return $this;
    }
    public function onImageComparisonResultsEvent_1($imageComparisonResultsEvent) {
        $this->imageComparisonInfoVector->add_1($imageComparisonResultsEvent);
        $this->run_0();
    }
    public function onEvent_1($allBinaryEventObject) {
        $this->onImageComparisonResultsEvent_1($allBinaryEventObject);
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
            $imageComparisonResultsEvent = $this->imageComparisonInfoVector->get_1(0);
            $imageComparisonInfo = $imageComparisonResultsEvent->getImageComparisonResult_0();
            $this->logUtil->putF_3($imageComparisonInfo->toString_0(), $this, $this->commonStrings->RUN);
            (new \org\allbinary\media\image\comparison\ComparisonImageInputOutput())->jinit_ComparisonImageInputOutput_0()->save_2($imageComparisonInfo, $imageComparisonInfo->getFrameTwo_0());
            $this->imageComparisonInfoVector->remove_1($imageComparisonInfo);
            $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->ELAPSED) . ($timeHelper->getElapsedTNT_0())), $this, $this->commonStrings->RUN);
            $this->logUtil->putF_3($this->commonStrings->END, $this, $this->commonStrings->RUN);
        } catch (\Throwable $jxN69709) {
            $jcN69709 = \JR::caught($jxN69709);
            if (($jcN69709 instanceof \java\lang\Exception)) {
                $e = $jcN69709;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN69709;
            }
        }
    }
}

\org\allbinary\media\image\comparison\SaveImageComparisonWorker::jclinit();

