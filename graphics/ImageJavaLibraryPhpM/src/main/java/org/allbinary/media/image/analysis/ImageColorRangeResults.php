<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\analysis;

class ImageColorRangeResults extends \java\lang\Object_ {
    public $colorRangeInterface = null;
    public $matchingPixelsChecked = 0;
    public $totalPixelsChecked = 0;
    public static $jci_ImageColorRangeResults = false;

    public static function jclinit() {
        if (self::$jci_ImageColorRangeResults) {
            return;
        }
        self::$jci_ImageColorRangeResults = true;
    }

    public function initFields_ImageColorRangeResults() {
        return $this;
    }
    public function jinit_ImageColorRangeResults_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageColorRangeResults();
        $this->setColorRangeInterface_1((new \org\allbinary\media\image\analysis\ColorRange())->jinit_ColorRange_0());
        return $this;
    }
    public function getColorRangeInterface_0() {
        return $this->colorRangeInterface;
    }
    public function setColorRangeInterface_1($colorRangeInterface) {
        $this->colorRangeInterface = $colorRangeInterface;
    }
    public function getMatchingPixelsChecked_0() {
        return $this->matchingPixelsChecked;
    }
    public function setMatchingPixelsChecked_1($matchingPixelsChecked) {
        $this->matchingPixelsChecked = $matchingPixelsChecked;
    }
    public function addMatchingPixelsChecked_0() {
        $this->matchingPixelsChecked = \JR::ladd($this->matchingPixelsChecked, +1);
    }
    public function getTotalPixelsChecked_0() {
        return $this->totalPixelsChecked;
    }
    public function addTotalPixelsChecked_0() {
        $this->totalPixelsChecked = \JR::ladd($this->totalPixelsChecked, +1);
    }
    public function setTotalPixelsChecked_1($totalPixelsChecked) {
        $this->totalPixelsChecked = $totalPixelsChecked;
    }
    public function getPercent_0() {
        return (\JR::f32(\JR::ddiv(\JR::f32($this->getMatchingPixelsChecked_0()), \JR::f32($this->getTotalPixelsChecked_0()))));
    }
}

\org\allbinary\media\image\analysis\ImageColorRangeResults::jclinit();

