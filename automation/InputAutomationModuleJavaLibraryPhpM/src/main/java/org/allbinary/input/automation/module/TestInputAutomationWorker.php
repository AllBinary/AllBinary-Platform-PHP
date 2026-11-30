<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module;

class TestInputAutomationWorker extends \java\lang\Object_ {
    public $captureWorker = null;
    public $imageComparisonWorker = null;
    public $motionRectanglesWorker = null;
    public $changedPixelsImageComparisonResultsWorker = null;
    public $saveMotionRectanglesAsImagesWorker = null;
    public $moveMouseToFirstMotionRectanglesResultsWorker = null;
    public static $jci_TestInputAutomationWorker = false;

    public static function jclinit() {
        if (self::$jci_TestInputAutomationWorker) {
            return;
        }
        self::$jci_TestInputAutomationWorker = true;
    }

    public function initFields_TestInputAutomationWorker() {
        return $this;
    }
    public function jinit_TestInputAutomationWorker_0() {
        $this->jinit_Object_0();
        $this->initFields_TestInputAutomationWorker();
        $this->captureWorker = (new \org\allbinary\input\media\image\capture\ScreenCaptureImagesWorker())->jinit_ScreenCaptureImagesWorker_0();
        $this->changedPixelsImageComparisonResultsWorker = (new \org\allbinary\media\image\comparison\SaveImageComparisonWorker())->jinit_SaveImageComparisonWorker_0();
        $this->saveMotionRectanglesAsImagesWorker = (new \org\allbinary\media\image\comparison\motion\SaveMotionRectanglesResultsWorker())->jinit_SaveMotionRectanglesResultsWorker_0();
        $this->moveMouseToFirstMotionRectanglesResultsWorker = (new \org\allbinary\media\image\comparison\motion\TestInputForMotionRectanglesResultsWorker())->jinit_TestInputForMotionRectanglesResultsWorker_0();
        $this->motionRectanglesWorker->addListenerInterface_1($this->saveMotionRectanglesAsImagesWorker);
        $this->motionRectanglesWorker->addListenerInterface_1($this->moveMouseToFirstMotionRectanglesResultsWorker);
        $this->imageComparisonWorker->addListenerInterface_1($this->changedPixelsImageComparisonResultsWorker);
        $this->imageComparisonWorker->addListenerInterface_1($this->motionRectanglesWorker);
        $this->captureWorker->addListenerInterface_1($this->imageComparisonWorker);
        return $this;
    }
}

\org\allbinary\input\automation\module\TestInputAutomationWorker::jclinit();

