<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic;

class SavedCaptureImagesWorker extends \org\allbinary\logic\util\event\handler\BasicEventHandler implements \org\allbinary\input\media\image\capture\CaptureWorkerInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $running = false;
    public $screenScavangerRobot = null;
    public $savedCaptureGenericProfileDataWorkerType = null;
    public static $jci_SavedCaptureImagesWorker = false;
    public static $index = 0;

    public static function jclinit() {
        if (self::$jci_SavedCaptureImagesWorker) {
            return;
        }
        self::$jci_SavedCaptureImagesWorker = true;
    }

    public function initFields_SavedCaptureImagesWorker() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_SavedCaptureImagesWorker_1($savedCaptureGenericProfileDataWorkerType) {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_SavedCaptureImagesWorker();
        $this->savedCaptureGenericProfileDataWorkerType = $savedCaptureGenericProfileDataWorkerType;
        $this->screenScavangerRobot = (new \org\allbinary\input\media\image\capture\ScreenScavangerRobot())->jinit_ScreenScavangerRobot_0();
        self::$index = \org\allbinary\input\media\image\capture\ProcessingFrameIndexFactory::next_0();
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
    public function run_0() {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->RUN);
            $this->setRunning_1(true);
            $timeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(1000);
            while ($this->isRunning_0()) {
                $timeHelper->setStartTimeTNT_0();
                $frame = \JR::box('Long', self::$index);
                $filePathStringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $filePathStringBuffer->append_1($this->savedCaptureGenericProfileDataWorkerType->getPath_0());
                $filePathStringBuffer->append_1(\org\allbinary\logic\java\number\LongUtil::fillIn_1(\JN::toString_0($frame)));
                $filePathStringBuffer->append_1(\org\allbinary\logic\visual\media\MediaDataFactory::getInstance_0()->JPG->getExtension_0());
                $filePath = $filePathStringBuffer->toString_0();
                $this->logUtil->putF_3(('Loading Image File Path: ' . \JR::s($filePath)), $this, $this->commonStrings->RUN);
                $file = (new \java\io\File())->jinit_File_1($filePath);
                if ($file->isFile_0()) {
                    $bufferedImage = \javax\imageio\ImageIO::read_1($file);
                    self::$index = \JR::ladd(self::$index, +1);
                    \org\allbinary\input\media\image\capture\CapturedBufferedImagesCacheSingleton::getInstance_0()->add_1((new \org\allbinary\media\image\cache\BufferedImageFrameCacheable())->jinit_BufferedImageFrameCacheable_2($bufferedImage, $frame));
                    $capturedImageEvent = (new \org\allbinary\input\media\image\capture\CapturedImageWorkerResultsEvent())->jinit_CapturedImageWorkerResultsEvent_3($this, $frame, $bufferedImage);
                    $this->fireEvent_1($capturedImageEvent);
                } else {
                    $this->logUtil->putF_3(('Could Not Load File: ' . \JR::s($filePath)), $this, $this->commonStrings->RUN);
                }
                $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->ELAPSED) . ($timeHelper->getElapsedTNT_0())), $this, $this->commonStrings->RUN);
                $this->setRunning_1(false);
            }
            $this->logUtil->putF_3($this->commonStrings->END, $this, $this->commonStrings->RUN);
        } catch (\Throwable $jxN71970) {
            $jcN71970 = \JR::caught($jxN71970);
            if (($jcN71970 instanceof \java\lang\Exception)) {
                $e = $jcN71970;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->RUN, $e);
            } else {
                throw $jxN71970;
            }
        }
    }
}

\org\allbinary\input\automation\module\generic\SavedCaptureImagesWorker::jclinit();

