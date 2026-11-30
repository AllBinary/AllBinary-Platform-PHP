<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\media\image\capture;

class CapturedImageWorkerResultsEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $frame = null;
    public $bufferedImage = null;
    public static $jci_CapturedImageWorkerResultsEvent = false;

    public static function jclinit() {
        if (self::$jci_CapturedImageWorkerResultsEvent) {
            return;
        }
        self::$jci_CapturedImageWorkerResultsEvent = true;
    }

    public function initFields_CapturedImageWorkerResultsEvent() {
        return $this;
    }
    public function jinit_CapturedImageWorkerResultsEvent_3($anyType, $frame, $bufferedImage) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_CapturedImageWorkerResultsEvent();
        $this->frame = $frame;
        $this->setBufferedImage_1($bufferedImage);
        return $this;
    }
    public function getBufferedImage_0() {
        return $this->bufferedImage;
    }
    public function setBufferedImage_1($bufferedImage) {
        $this->bufferedImage = $bufferedImage;
    }
    public function getFrame_0() {
        return $this->frame;
    }
}

\org\allbinary\input\media\image\capture\CapturedImageWorkerResultsEvent::jclinit();

