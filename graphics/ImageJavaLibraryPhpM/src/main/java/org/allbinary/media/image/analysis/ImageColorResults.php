<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\analysis;

class ImageColorResults extends \java\lang\Object_ {
    public $colorRange = null;
    public $colorAverage = null;
    public static $jci_ImageColorResults = false;

    public static function jclinit() {
        if (self::$jci_ImageColorResults) {
            return;
        }
        self::$jci_ImageColorResults = true;
    }

    public function initFields_ImageColorResults() {
        return $this;
    }
    public function jinit_ImageColorResults_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageColorResults();
        $this->setColorRange_1((new \org\allbinary\media\image\analysis\ColorRange())->jinit_ColorRange_0());
        $this->getColorRange_0()->setMaxRed_1(-1);
        $this->getColorRange_0()->setMaxGreen_1(-1);
        $this->getColorRange_0()->setMaxBlue_1(-1);
        $this->getColorRange_0()->setMinRed_1(256);
        $this->getColorRange_0()->setMinGreen_1(256);
        $this->getColorRange_0()->setMinBlue_1(256);
        $this->setColorAverage_1((new \org\allbinary\media\image\analysis\ColorAverage())->jinit_ColorAverage_0());
        return $this;
    }
    public function getColorRange_0() {
        return $this->colorRange;
    }
    public function setColorRange_1($colorRange) {
        $this->colorRange = $colorRange;
    }
    public function getColorAverage_0() {
        return $this->colorAverage;
    }
    public function setColorAverage_1($colorAverage) {
        $this->colorAverage = $colorAverage;
    }
}

\org\allbinary\media\image\analysis\ImageColorResults::jclinit();

