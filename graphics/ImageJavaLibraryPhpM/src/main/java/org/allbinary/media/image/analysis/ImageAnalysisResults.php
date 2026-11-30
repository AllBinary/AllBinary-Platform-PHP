<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\analysis;

class ImageAnalysisResults extends \java\lang\Object_ {
    public $imageColorRangeResults = null;
    public $imageColorResults = null;
    public $averageAmbientLevel = 0.0;
    public static $jci_ImageAnalysisResults = false;

    public static function jclinit() {
        if (self::$jci_ImageAnalysisResults) {
            return;
        }
        self::$jci_ImageAnalysisResults = true;
    }

    public function initFields_ImageAnalysisResults() {
        return $this;
    }
    public function jinit_ImageAnalysisResults_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageAnalysisResults();
        $this->imageColorRangeResults = (new \org\allbinary\media\image\analysis\ImageColorRangeResults())->jinit_ImageColorRangeResults_0();
        $this->imageColorResults = (new \org\allbinary\media\image\analysis\ImageColorResults())->jinit_ImageColorResults_0();
        return $this;
    }
    public function getImageColorRangeResults_0() {
        return $this->imageColorRangeResults;
    }
    public function setImageColorRangeResults_1($imageColorRangeResults) {
        $this->imageColorRangeResults = $imageColorRangeResults;
    }
    public function getAverageAmbientLevel_0() {
        return $this->averageAmbientLevel;
    }
    public function setAverageAmbientLevel_1($averageAmbientLevel) {
        $this->averageAmbientLevel = $averageAmbientLevel;
    }
    public function getImageColorResults_0() {
        return $this->imageColorResults;
    }
    public function setImageColorResults_1($imageColorResults) {
        $this->imageColorResults = $imageColorResults;
    }
}

\org\allbinary\media\image\analysis\ImageAnalysisResults::jclinit();

