<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\search;

class ImageComparisonSearchResultsEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $imageComparisonSearch = null;
    public static $jci_ImageComparisonSearchResultsEvent = false;

    public static function jclinit() {
        if (self::$jci_ImageComparisonSearchResultsEvent) {
            return;
        }
        self::$jci_ImageComparisonSearchResultsEvent = true;
    }

    public function initFields_ImageComparisonSearchResultsEvent() {
        return $this;
    }
    public function jinit_ImageComparisonSearchResultsEvent_2($anyType, $imageComparisonSearch) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_ImageComparisonSearchResultsEvent();
        $this->setImageComparisonSearch_1($imageComparisonSearch);
        return $this;
    }
    public function getImageComparisonSearch_0() {
        return $this->imageComparisonSearch;
    }
    public function setImageComparisonSearch_1($imageComparisonSearch) {
        $this->imageComparisonSearch = $imageComparisonSearch;
    }
}

\org\allbinary\media\image\search\ImageComparisonSearchResultsEvent::jclinit();

