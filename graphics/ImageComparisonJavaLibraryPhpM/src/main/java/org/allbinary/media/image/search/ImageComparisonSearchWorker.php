<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\search;

class ImageComparisonSearchWorker extends \org\allbinary\logic\util\event\handler\BasicEventHandler implements \org\allbinary\media\image\comparison\ImageComparisonResultsListener {
    public $logUtil = null;
    public $commonStrings = null;
    public $imageComparisonInfoVector = null;
    public $index = 0;
    public $running = false;
    public $imageSearchConstraintsInterface = null;
    public static $jci_ImageComparisonSearchWorker = false;

    public static function jclinit() {
        if (self::$jci_ImageComparisonSearchWorker) {
            return;
        }
        self::$jci_ImageComparisonSearchWorker = true;
    }

    public function initFields_ImageComparisonSearchWorker() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_ImageComparisonSearchWorker_1($imageSearchConstraintsInterface) {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_ImageComparisonSearchWorker();
        $this->imageComparisonInfoVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->imageSearchConstraintsInterface = $imageSearchConstraintsInterface;
        return $this;
    }
    public function onImageComparisonResultsEvent_1($imageComparisonResultsEvent) {
        $this->imageComparisonInfoVector->add_1($imageComparisonResultsEvent->getImageComparisonResult_0());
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
            $imageComparisonInfo = $this->imageComparisonInfoVector->get_1(0);
            $this->logUtil->putF_3($imageComparisonInfo->toString_0(), $this, $this->commonStrings->RUN);
            $latestBufferedImage = $imageComparisonInfo->getBufferedImages_0()[1];
            $this->imageComparisonInfoVector->remove_1($imageComparisonInfo);
            $this->index = \JR::ladd($this->index, +1);
            $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->ELAPSED) . ($timeHelper->getElapsedTNT_0())), $this, $this->commonStrings->RUN);
            $this->setRunning_1(false);
            $this->logUtil->putF_3($this->commonStrings->END, $this, $this->commonStrings->RUN);
        } catch (\Throwable $jxN70161) {
            $jcN70161 = \JR::caught($jxN70161);
            if (($jcN70161 instanceof \java\lang\Exception)) {
                $e = $jcN70161;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN70161;
            }
        }
    }
}

\org\allbinary\media\image\search\ImageComparisonSearchWorker::jclinit();

