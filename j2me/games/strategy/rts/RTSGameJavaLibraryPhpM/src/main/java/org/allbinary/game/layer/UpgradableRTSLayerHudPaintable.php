<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class UpgradableRTSLayerHudPaintable extends \org\allbinary\game\layer\SelectionHudPaintable {
    public $PERCENT = null;
    public $rtsLayer = null;
    public $costY = 0;
    public $costY1 = 0;
    public $percentCompleteX2 = 0;
    public $rtsLayerCompositePaintableLateInit = null;
    public $charHeight = 0;
    public $charWidth = 0;
    public $percentComplete = 0;
    public $percentCompleteX = 0;
    public $percentCompleteArray = null;
    public $currentTotalDigits = 0;
    public static $jci_UpgradableRTSLayerHudPaintable = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_UpgradableRTSLayerHudPaintable) {
            return;
        }
        self::$jci_UpgradableRTSLayerHudPaintable = true;
        self::$instance = (new \org\allbinary\game\layer\UpgradableRTSLayerHudPaintable())->jinit_UpgradableRTSLayerHudPaintable_0();
    }

    public function initFields_UpgradableRTSLayerHudPaintable() {
        $this->PERCENT = '%';
        $this->rtsLayer = \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0();
        $this->percentCompleteArray = \org\allbinary\logic\java\character\CharArrayFactory::getInstance_0()->getZeroCharArray_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_UpgradableRTSLayerHudPaintable_0() {
        $this->jinit_SelectionHudPaintable_0();
        $this->initFields_UpgradableRTSLayerHudPaintable();
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        parent::updateMeasurement_1($graphics);
        $font = $graphics->getFont_0();
        $this->charHeight = $font->getHeight_0();
        $this->charWidth = \org\allbinary\graphics\font\MyFontProcessor::defaultCharWidth_1($font);
    }
    public function update_0() {
        parent::update_0();
        $commonButtons = \org\allbinary\input\motion\button\CommonButtons::getInstance_0();
        $this->costY = (\JR::arith('PLUS', $this->y, $commonButtons->STANDARD_BUTTON_SIZE));
        $this->costY1 = (\JR::arith('MINUS', \JR::arith('PLUS', $this->y, $commonButtons->STANDARD_BUTTON_SIZE), $this->charHeight));
        $this->percentCompleteX2 = \JR::arith('MINUS', \JR::arith('PLUS', $this->imageX, $commonButtons->STANDARD_BUTTON_SIZE), $this->charWidth);
        $displayInfoSingleton = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        if (($displayInfoSingleton->getLastWidth_0() > 320)) {
            $this->rtsLayerCompositePaintableLateInit = (new \org\allbinary\game\layer\UpgradableWideRTSLayerPaintable())->jinit_UpgradableWideRTSLayerPaintable_1($this);
        } else {
            $this->rtsLayerCompositePaintableLateInit = (new \org\allbinary\game\layer\RTSLayerCompositePaintable())->jinit_RTSLayerCompositePaintable_1($this);
        }
    }
    public function updateSelectionInfo_0() {
        $rtsLayer = $this->getRtsLayer_0();
        $this->rtsLayerCompositePaintableLateInit->update_1($rtsLayer);
        $this->setAnimationInterface_1($rtsLayer->getVerticleBuildAnimationInterface_0());
        $this->setName_1($rtsLayer->getName_0());
    }
    public function updateInfo_0() {
        $rtsLayer = $this->getRtsLayer_0();
        $this->percentComplete = $rtsLayer->getPercentComplete_0();
        if (($this->percentComplete < 10)) {
            $this->percentCompleteX = 32;
        } else if (($this->percentComplete < 100)) {
            $this->percentCompleteX = 24;
        } else {
            $this->percentCompleteX = 16;
        }
        $this->percentCompleteArray = $this->getPrimitiveLongUtil_0()->getCharArray_1($this->percentComplete);
        $this->currentTotalDigits = $this->getPrimitiveLongUtil_0()->getCurrentTotalDigits_0();
    }
    public function paint_1($graphics) {
        parent::paint_1($graphics);
        $this->rtsLayerCompositePaintableLateInit->paint_1($graphics);
        $graphics->drawChars_6($this->percentCompleteArray, 0, $this->currentTotalDigits, \JR::arith('PLUS', $this->imageX, $this->percentCompleteX), $this->costY, 0);
        $graphics->drawString_4($this->PERCENT, $this->percentCompleteX2, $this->costY, 0);
        $this->getAnimationInterface_0()->paintXY_3($graphics, $this->imageX, $this->y);
    }
    public function setRtsLayer_1($rtsLayer) {
        $this->rtsLayer = $rtsLayer;
    }
    public function getRtsLayer_0() {
        return $this->rtsLayer;
    }
}

\org\allbinary\game\layer\UpgradableRTSLayerHudPaintable::jclinit();

