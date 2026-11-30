<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\motion;

class TestInputForMotionRectanglesResultsWorker extends \java\lang\Object_ implements \org\allbinary\media\image\comparison\motion\MotionRectanglesResultsListener {
    public $logUtil = null;
    public $commonStrings = null;
    public $index = 0;
    public $running = false;
    public $motionRectanglesVector = null;
    public static $jci_TestInputForMotionRectanglesResultsWorker = false;

    public static function jclinit() {
        if (self::$jci_TestInputForMotionRectanglesResultsWorker) {
            return;
        }
        self::$jci_TestInputForMotionRectanglesResultsWorker = true;
    }

    public function initFields_TestInputForMotionRectanglesResultsWorker() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_TestInputForMotionRectanglesResultsWorker_0() {
        $this->jinit_Object_0();
        $this->initFields_TestInputForMotionRectanglesResultsWorker();
        $this->motionRectanglesVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function getMotionRectanglesVector_0() {
        return $this->motionRectanglesVector;
    }
    public function onMotionRectanglesImageComparisonResultsEvent_1($motionRectanglesImageComparisonResultsEvent) {
        $this->getMotionRectanglesVector_0()->add_1($motionRectanglesImageComparisonResultsEvent->getMotionRectangles_0());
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
            $motionRectangles = $this->getMotionRectanglesVector_0()->get_1(0);
            $motionRectangleVector = $motionRectangles->getVector_0();
            if (($motionRectangleVector->size_0() > 0)) {
                $rectangle = $motionRectangleVector->get_1(0);
                $robotHashtable = \org\allbinary\input\automation\robot\InputRobotFactory::getInstance_0()->get_0();
                $inputTypeNameArray = $robotHashtable->keySet_0()->toArray_0();
                $size = \count($inputTypeNameArray);
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $inputTypeNameString = $inputTypeNameArray[$index];
                    $inputRobotInterface = $robotHashtable->get_1($inputTypeNameString);
                    $inputRobotInterface->mouseMoveToTarget_1($rectangle);
                    if ((\JS::compareTo_1($inputRobotInterface->getName_0(), \org\allbinary\input\automation\robot\TempInputRobotNames::$DX_NAME) == 0)) {
                        $inputRobotInterface->mousePress_1(\java\awt\event\InputEvent::$BUTTON1_MASK);
                        \java\lang\Thread::sleep_1(300);
                        $inputRobotInterface->mouseRelease_1(\java\awt\event\InputEvent::$BUTTON1_MASK);
                        $inputRobotInterface->mousePress_1(\java\awt\event\InputEvent::$BUTTON2_MASK);
                        \java\lang\Thread::sleep_1(300);
                        $inputRobotInterface->mouseRelease_1(\java\awt\event\InputEvent::$BUTTON2_MASK);
                        $inputRobotInterface->mousePress_1(\java\awt\event\InputEvent::$BUTTON3_MASK);
                        \java\lang\Thread::sleep_1(300);
                        $inputRobotInterface->mouseRelease_1(\java\awt\event\InputEvent::$BUTTON3_MASK);
                        $inputRobotInterface->keyPress_1(\java\awt\event\KeyEvent::$VK_1);
                        \java\lang\Thread::sleep_1(300);
                        $inputRobotInterface->keyRelease_1(\java\awt\event\KeyEvent::$VK_1);
                        $inputRobotInterface->keyPress_1(\java\awt\event\KeyEvent::$VK_2);
                        \java\lang\Thread::sleep_1(300);
                        $inputRobotInterface->keyRelease_1(\java\awt\event\KeyEvent::$VK_2);
                        $inputRobotInterface->keyPress_1(\java\awt\event\KeyEvent::$VK_3);
                        \java\lang\Thread::sleep_1(300);
                        $inputRobotInterface->keyRelease_1(\java\awt\event\KeyEvent::$VK_3);
                        $inputRobotInterface->keyPress_1(\java\awt\event\KeyEvent::$VK_4);
                        \java\lang\Thread::sleep_1(300);
                        $inputRobotInterface->keyRelease_1(\java\awt\event\KeyEvent::$VK_4);
                        $inputRobotInterface->keyPress_1(\java\awt\event\KeyEvent::$VK_F1);
                        \java\lang\Thread::sleep_1(300);
                        $inputRobotInterface->keyRelease_1(\java\awt\event\KeyEvent::$VK_F1);
                    }
                }
            }
            $this->index = \JR::ladd($this->index, +1);
            $this->getMotionRectanglesVector_0()->remove_1($motionRectangles);
            $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->ELAPSED) . ($timeHelper->getElapsedTNT_0())), $this, $this->commonStrings->RUN);
            $this->logUtil->putF_3($this->commonStrings->END, $this, $this->commonStrings->RUN);
        } catch (\Throwable $jxN75947) {
            $jcN75947 = \JR::caught($jxN75947);
            if (($jcN75947 instanceof \java\lang\Exception)) {
                $e = $jcN75947;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN75947;
            }
        }
    }
}

\org\allbinary\media\image\comparison\motion\TestInputForMotionRectanglesResultsWorker::jclinit();

