<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\motion;

class MotionRectanglesWorker extends \org\allbinary\logic\util\event\handler\BasicEventHandler implements \org\allbinary\media\image\comparison\ImageComparisonResultsListener {
    public $logUtil = null;
    public $commonStrings = null;
    public $imageComparisonInfoVector = null;
    public $motionRectangleConstraintsInterface = null;
    public $index = 0;
    public $running = false;
    public static $jci_MotionRectanglesWorker = false;

    public static function jclinit() {
        if (self::$jci_MotionRectanglesWorker) {
            return;
        }
        self::$jci_MotionRectanglesWorker = true;
    }

    public function initFields_MotionRectanglesWorker() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->imageComparisonInfoVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_MotionRectanglesWorker_1($motionRectangleConstraintsInterface) {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_MotionRectanglesWorker();
        $this->motionRectangleConstraintsInterface = $motionRectangleConstraintsInterface;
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
            $allMotionRectangles = (new \org\allbinary\media\image\comparison\motion\AllMotionRectangles())->jinit_AllMotionRectangles_1($imageComparisonInfo);
            \org\allbinary\media\image\comparison\motion\AllMotionRectanglesResultsCacheSingleton::getInstance_0()->add_1((new \org\allbinary\media\image\comparison\motion\MotionRectanglesResultsFrameCacheable())->jinit_MotionRectanglesResultsFrameCacheable_2($allMotionRectangles, $imageComparisonInfo->getFrameTwo_0()));
            $consolidatedMotionRectangles = (new \org\allbinary\media\image\comparison\motion\ConsolidateMotionRectangles())->jinit_ConsolidateMotionRectangles_1($allMotionRectangles);
            \org\allbinary\media\image\comparison\motion\ConsolidatedMotionRectanglesResultsCacheSingleton::getInstance_0()->add_1((new \org\allbinary\media\image\comparison\motion\MotionRectanglesResultsFrameCacheable())->jinit_MotionRectanglesResultsFrameCacheable_2($consolidatedMotionRectangles, $imageComparisonInfo->getFrameTwo_0()));
            $constrainedMotionRectangles = (new \org\allbinary\media\image\comparison\motion\ConstrainedMotionRectangles())->jinit_ConstrainedMotionRectangles_2($this->motionRectangleConstraintsInterface, $consolidatedMotionRectangles);
            $constrainedMotionRectangles->applyMotionRectangleConstraints_1($consolidatedMotionRectangles);
            \org\allbinary\media\image\comparison\motion\ConstrainedMotionRectanglesResultsCacheSingleton::getInstance_0()->add_1((new \org\allbinary\media\image\comparison\motion\MotionRectanglesResultsFrameCacheable())->jinit_MotionRectanglesResultsFrameCacheable_2($constrainedMotionRectangles, $imageComparisonInfo->getFrameTwo_0()));
            $this->fireEvent_1((new \org\allbinary\media\image\comparison\motion\MotionRectanglesResultsEvent())->jinit_MotionRectanglesResultsEvent_3($this, $imageComparisonInfo->getFrameTwo_0(), $constrainedMotionRectangles));
            $this->imageComparisonInfoVector->remove_1($imageComparisonResultsEvent);
            $this->index = \JR::ladd($this->index, +1);
            $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->ELAPSED) . ($timeHelper->getElapsedTNT_0())), $this, $this->commonStrings->RUN);
            $this->setRunning_1(false);
            $this->logUtil->putF_3($this->commonStrings->END, $this, $this->commonStrings->RUN);
        } catch (\Throwable $jxN70576) {
            $jcN70576 = \JR::caught($jxN70576);
            if (($jcN70576 instanceof \java\lang\Exception)) {
                $e = $jcN70576;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN70576;
            }
        }
    }
}

\org\allbinary\media\image\comparison\motion\MotionRectanglesWorker::jclinit();

