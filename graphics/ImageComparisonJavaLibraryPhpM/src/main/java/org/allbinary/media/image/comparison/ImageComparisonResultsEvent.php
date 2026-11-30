<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison;

class ImageComparisonResultsEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $imageComparisonResult = null;
    public static $jci_ImageComparisonResultsEvent = false;

    public static function jclinit() {
        if (self::$jci_ImageComparisonResultsEvent) {
            return;
        }
        self::$jci_ImageComparisonResultsEvent = true;
    }

    public function initFields_ImageComparisonResultsEvent() {
        return $this;
    }
    public function jinit_ImageComparisonResultsEvent_2($anyType, $imageComparisonInfo) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_ImageComparisonResultsEvent();
        $this->setImageComparisonResult_1($imageComparisonInfo);
        return $this;
    }
    public function getImageComparisonResult_0() {
        return $this->imageComparisonResult;
    }
    public function setImageComparisonResult_1($imageComparisonResult) {
        $this->imageComparisonResult = $imageComparisonResult;
    }
}

\org\allbinary\media\image\comparison\ImageComparisonResultsEvent::jclinit();

