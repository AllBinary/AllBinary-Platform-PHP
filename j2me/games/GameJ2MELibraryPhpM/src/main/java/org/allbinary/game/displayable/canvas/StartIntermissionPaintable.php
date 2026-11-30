<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class StartIntermissionPaintable extends \org\allbinary\graphics\paint\InitUpdatePaintable implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $fontDebugFactory = null;
    public $basicSetColorUtil = null;
    public $gameCanvas = null;
    public $stringArray = null;
    public $fontSize = 0;
    public $font = null;
    public $lastWidth = null;
    public $updateMyFontProcessor = null;
    public $myFontProcessor = null;
    public $basicColor = null;
    public $color = 0;
    public $lineYOffsetArray = null;
    public $hasChanged = false;
    public $anchor = 0;
    public $fontHeightP = 0;
    public $BEGIN_LEVEL = null;
    public $EMPTY_STRING = null;
    public static $jci_StartIntermissionPaintable = false;

    public static function jclinit() {
        if (self::$jci_StartIntermissionPaintable) {
            return;
        }
        self::$jci_StartIntermissionPaintable = true;
    }

    public function initFields_StartIntermissionPaintable() {
        $this->fontDebugFactory = \org\allbinary\graphics\font\FontDebugFactory::getInstance_0();
        $this->basicSetColorUtil = \org\allbinary\graphics\color\BasicColorSetUtil::getInstance_0();
        $this->updateMyFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->myFontProcessor = $this->updateMyFontProcessor;
        $this->basicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK;
        $this->lineYOffsetArray = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY;
        $this->hasChanged = true;
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        $this->BEGIN_LEVEL = 'Begin Level ';
        $this->EMPTY_STRING = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public function jinit_StartIntermissionPaintable_4($gameCanvas, $stringArray, $basicColor, $font) {
        $this->jinit_InitUpdatePaintable_0();
        $this->initFields_StartIntermissionPaintable();
        $this->gameCanvas = $gameCanvas;
        $this->stringArray = $stringArray;
        $this->lastWidth = \JR::newArray(\count($this->stringArray), 0);
        $this->setBasicColorP_1($basicColor);
        $this->color = $basicColor->intValue_0();
        $this->fontSize = $font->getSize_0();
        $this->font = $font;
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->fontHeightP = $font->getHeight_0();
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $existingFont = $graphics->getFont_0();
        $this->fontDebugFactory->setFont_2($this->font, $graphics);
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->basicSetColorUtil->setBasicColorP3_3($graphics, $this->basicColor, $this->color);
        $beginWidth = 0;
        $index = \JR::i32(\count($this->lineYOffsetArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            if ($this->hasChanged) {
                $this->lastWidth[$index] = (\JR::shr($graphics->getFont_0()->stringWidth_1($this->stringArray[$index]), 1));
            }
            $beginWidth = $this->lastWidth[$index];
            $graphics->drawString_4($this->stringArray[$index], \JR::i32($displayInfo->getLastHalfWidth_0() - $beginWidth), \JR::i32($displayInfo->getLastHalfHeight_0() - $this->lineYOffsetArray[$index]), $this->anchor);
        }
        $this->hasChanged = false;
        $this->fontDebugFactory->setFont_2($existingFont, $graphics);
    }
    public function update_0() {
        $level = $this->gameCanvas->getLayerManager_0()->getGameInfo_0()->getCurrentLevel_0();
        $this->stringArray[0] = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->BEGIN_LEVEL)->appendint_1($level)->toString_0();
        $index = \JR::i32(\count($this->stringArray) - 1);
        for (; ($index >= 1); $index = \JR::i32($index - 1)) {
            $this->stringArray[$index] = $this->EMPTY_STRING;
        }
    }
    public function setBasicColorP_1($basicColor) {
        $this->basicColor = $basicColor;
    }
    public function getBasicColorP_0() {
        return $this->basicColor;
    }
}

\org\allbinary\game\displayable\canvas\StartIntermissionPaintable::jclinit();

