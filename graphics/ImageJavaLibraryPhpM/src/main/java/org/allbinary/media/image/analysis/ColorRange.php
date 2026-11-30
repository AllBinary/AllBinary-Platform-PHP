<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\analysis;

class ColorRange extends \java\lang\Object_ implements \org\allbinary\media\image\analysis\ColorRangeInterface {
    public $minRed = 0;
    public $maxRed = 0;
    public $minGreen = 0;
    public $maxGreen = 0;
    public $minBlue = 0;
    public $maxBlue = 0;
    public static $jci_ColorRange = false;

    public static function jclinit() {
        if (self::$jci_ColorRange) {
            return;
        }
        self::$jci_ColorRange = true;
    }

    public function initFields_ColorRange() {
        return $this;
    }
    public function jinit_ColorRange_0() {
        $this->jinit_Object_0();
        $this->initFields_ColorRange();
        $this->minRed = 0;
        $this->maxRed = 0;
        $this->minGreen = 0;
        $this->maxGreen = 0;
        $this->minBlue = 0;
        $this->maxBlue = 0;
        return $this;
    }
    public function getMinRed_0() {
        return $this->minRed;
    }
    public function setMinRed_1($minRed) {
        $this->minRed = $minRed;
    }
    public function getMaxRed_0() {
        return $this->maxRed;
    }
    public function setMaxRed_1($maxRed) {
        $this->maxRed = $maxRed;
    }
    public function getMinGreen_0() {
        return $this->minGreen;
    }
    public function setMinGreen_1($minGreen) {
        $this->minGreen = $minGreen;
    }
    public function getMaxGreen_0() {
        return $this->maxGreen;
    }
    public function setMaxGreen_1($maxGreen) {
        $this->maxGreen = $maxGreen;
    }
    public function getMinBlue_0() {
        return $this->minBlue;
    }
    public function setMinBlue_1($minBlue) {
        $this->minBlue = $minBlue;
    }
    public function getMaxBlue_0() {
        return $this->maxBlue;
    }
    public function setMaxBlue_1($maxBlue) {
        $this->maxBlue = $maxBlue;
    }
    public function isInRange_1($color) {
        if ((((((($color->getRed_0() >= $this->getMinRed_0()) && ($color->getRed_0() <= $this->getMaxRed_0())) && ($color->getGreen_0() >= $this->getMinGreen_0())) && ($color->getGreen_0() <= $this->getMaxGreen_0())) && ($color->getBlue_0() >= $this->getMinBlue_0())) && ($color->getBlue_0() <= $this->getMaxBlue_0()))) {
            return true;
        } else {
            return false;
        }
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('getMinRed(): ');
        $stringBuffer->appendint_1($this->getMinRed_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
        $stringBuffer->append_1('getMaxRed(): ');
        $stringBuffer->appendint_1($this->getMaxRed_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
        $stringBuffer->append_1('getMinGreen(): ');
        $stringBuffer->appendint_1($this->getMinGreen_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
        $stringBuffer->append_1('getMaxGreen(): ');
        $stringBuffer->appendint_1($this->getMaxGreen_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
        $stringBuffer->append_1('getMinBlue(): ');
        $stringBuffer->appendint_1($this->getMinGreen_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
        $stringBuffer->append_1('getMaxBlue(): ');
        $stringBuffer->appendint_1($this->getMaxBlue_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\media\image\analysis\ColorRange::jclinit();

