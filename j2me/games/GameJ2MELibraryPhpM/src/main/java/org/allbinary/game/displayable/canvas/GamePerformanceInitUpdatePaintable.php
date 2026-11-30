<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class GamePerformanceInitUpdatePaintable extends \org\allbinary\graphics\paint\InitUpdatePaintable implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $halfHeight = 0;
    public $yArray = null;
    public $myFontProcessor = null;
    public $baseRefreshHelperCharArray = null;
    public $defaultStringWidth = 0;
    public $RED = 0;
    public static $jci_GamePerformanceInitUpdatePaintable = false;

    public static function jclinit() {
        if (self::$jci_GamePerformanceInitUpdatePaintable) {
            return;
        }
        self::$jci_GamePerformanceInitUpdatePaintable = true;
    }

    public function initFields_GamePerformanceInitUpdatePaintable() {
        $this->halfHeight = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0()->getLastHalfHeight_0();
        $this->yArray = \JR::arr([\JR::i32($this->halfHeight + 30), \JR::i32($this->halfHeight + 30), \JR::i32(\JR::i32($this->halfHeight + 30) + 15), \JR::i32(\JR::i32($this->halfHeight + 30) + 15), \JR::i32(\JR::i32($this->halfHeight + 30) + 30), \JR::i32(\JR::i32($this->halfHeight + 30) + 30), \JR::i32(\JR::i32($this->halfHeight + 30) + 45), \JR::i32(\JR::i32($this->halfHeight + 30) + 45)]);
        $this->myFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->baseRefreshHelperCharArray = \JR::newArray2(0, 0, 0);
        $this->RED = \JV::intValue_0(\org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->RED);
        return $this;
    }

    public function jinit_GamePerformanceInitUpdatePaintable_0() {
        $this->jinit_InitUpdatePaintable_0();
        $this->initFields_GamePerformanceInitUpdatePaintable();
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->defaultStringWidth = \org\allbinary\graphics\font\MyFontProcessor::defaultStringWidth_2($font, 2);
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function init_0() {
    }
    public function update_0() {
        $this->baseRefreshHelperCharArray = \org\allbinary\canvas\GameStatisticsFactory::getInstance_0()->to2DCharArray_0();
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $graphics->setColor_1($this->RED);
        $charArray = null;
        $charArray2 = null;
        $size2 = 0;
        $size3 = 0;
        $size = \JR::i32(\count($this->baseRefreshHelperCharArray) - 2);
        $index = $size;
        for (; ($index >= 0); $index = \JR::i32($index - 2)) {
            $charArray = $this->baseRefreshHelperCharArray[$index];
            $charArray2 = $this->baseRefreshHelperCharArray[\JR::i32($index + 1)];
            $size2 = \count($charArray);
            $size3 = \count($charArray2);
            $graphics->drawChars_6($charArray, 0, $size2, 0, $this->yArray[$index], 0);
            $graphics->drawChars_6($charArray2, 0, $size3, \JR::i32($size2 * $this->defaultStringWidth), $this->yArray[\JR::i32($index + 1)], 0);
        }
    }
}

\org\allbinary\game\displayable\canvas\GamePerformanceInitUpdatePaintable::jclinit();

