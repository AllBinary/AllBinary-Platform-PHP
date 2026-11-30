<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class RTSLayerHudPaintable extends \org\allbinary\game\layer\SelectionHudPaintable implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $weaponProperties = null;
    public $rtsLayer = null;
    public $costY = 0;
    public $costY1 = 0;
    public $fontHeight = 0;
    public static $jci_RTSLayerHudPaintable = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RTSLayerHudPaintable) {
            return;
        }
        self::$jci_RTSLayerHudPaintable = true;
        self::$instance = (new \org\allbinary\game\layer\RTSLayerHudPaintable())->jinit_RTSLayerHudPaintable_0();
    }

    public function initFields_RTSLayerHudPaintable() {
        $this->weaponProperties = \org\allbinary\logic\string\StringUtil::getInstance_0()->getArrayInstance_0();
        $this->rtsLayer = \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_RTSLayerHudPaintable_0() {
        $this->jinit_SelectionHudPaintable_0();
        $this->initFields_RTSLayerHudPaintable();
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        parent::updateMeasurement_1($graphics);
        $font = $graphics->getFont_0();
        $this->fontHeight = $font->getHeight_0();
        $this->costY1 = (\JR::arith('PLUS', $this->y, (\JR::i32((\JR::i32(\count($this->weaponProperties) + 1)) * $this->fontHeight))));
        if ((!\org\allbinary\AndroidUtil::isAndroid_0())) {
            $this->costY = $this->costY1;
        } else {
            $this->costY = (\JR::arith('PLUS', $this->y, (\JR::i32((\JR::i32(\count($this->weaponProperties) + 2)) * $this->fontHeight))));
        }
    }
    public function updateSelectionInfo_0() {
        $this->setName_1($this->getRtsLayer_0()->getName_0());
        $partInterface = $this->getRtsLayer_0()->getPartInterfaceArray_0()[0];
        $this->weaponProperties = $partInterface->getWeaponProperties_0()->toStringArray_0();
        $this->myFontProcessor = $this->updateMyFontProcessor;
    }
    public function paint_1($graphics) {
        parent::paint_1($graphics);
        $size = \count($this->weaponProperties);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $graphics->drawString_4($this->weaponProperties[$index], $this->textX, \JR::arith('PLUS', $this->y, (\JR::i32((\JR::i32($index + 1)) * $this->fontHeight))), 0);
        }
    }
    public function setRtsLayer_1($rtsLayer) {
        $this->rtsLayer = $rtsLayer;
    }
    public function getRtsLayer_0() {
        return $this->rtsLayer;
    }
}

\org\allbinary\game\layer\RTSLayerHudPaintable::jclinit();

