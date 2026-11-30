<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\part;

class CountedLayersHudPaintable extends \java\lang\Object_ implements \org\allbinary\graphics\paint\PaintableInterface, \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $displayInfoSingleton = null;
    public $partInterfaceArray = null;
    public $countedTotalStringColor = 0;
    public $countedPartsBorder = 0;
    public $startIndex = 0;
    public $dropSize = 0;
    public $myFontProcessor = null;
    public $height = 0;
    public static $jci_CountedLayersHudPaintable = false;
    public static $XXStringWidth = 0;

    public static function jclinit() {
        if (self::$jci_CountedLayersHudPaintable) {
            return;
        }
        self::$jci_CountedLayersHudPaintable = true;
    }

    public function initFields_CountedLayersHudPaintable() {
        $this->displayInfoSingleton = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->myFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        return $this;
    }
    public function jinit_CountedLayersHudPaintable_5($partInterfaceArray, $dropSize, $startIndex, $countedTotalStringColor, $countedPartsBorder) {
        $this->jinit_Object_0();
        $this->initFields_CountedLayersHudPaintable();
        $this->partInterfaceArray = $partInterfaceArray;
        $this->startIndex = $startIndex;
        $this->countedTotalStringColor = $countedTotalStringColor;
        $this->countedPartsBorder = $countedPartsBorder;
        $this->dropSize = $dropSize;
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->height = $font->getHeight_0();
        if (($this->dropSize > $font->getHeight_0())) {
            $this->height = $this->dropSize;
        }
        if ((self::$XXStringWidth == 0)) {
            $XXString = 'XX';
            self::$XXStringWidth = $font->stringWidth_1($XXString);
        }
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $lastWidth = $this->displayInfoSingleton->getLastWidth_0();
        $widthEdge = \JR::i32($lastWidth - $this->dropSize);
        $size = \count($this->partInterfaceArray);
        $count = 0;
        $y = 0;
        $countedLayerInterfaceFactory = null;
        $pickedUpLayerInterfaceFactoryInterface = null;
        $layerInterface = null;
        $charArray = null;
        $index = $this->startIndex;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $countedLayerInterfaceFactory = $this->partInterfaceArray[$index];
            if (($countedLayerInterfaceFactory->getTotal_0() > 0)) {
                $pickedUpLayerInterfaceFactoryInterface = $countedLayerInterfaceFactory->getCountedPickedUpLayerInterfaceFactory_0();
                $layerInterface = $pickedUpLayerInterfaceFactoryInterface->getIconLayer_0();
                $y = \JR::i32(40 + (\JR::i32($count * $this->height)));
                $layerInterface->setPosition_3($widthEdge, $y, $layerInterface->getZP_0());
                $layerInterface->paint_1($graphics);
                $graphics->setColor_1($this->countedTotalStringColor);
                $countedLayerInterfaceFactory->paint_1($graphics);
                $charArray = $countedLayerInterfaceFactory->getTotalString_0();
                $graphics->drawChars_6($charArray, 0, \count($charArray), \JR::i32($widthEdge - $countedLayerInterfaceFactory->getXOffset_0()), $y, 0);
                $count = \JR::i32($count + 1);
            }
        }
        if (($count > 0)) {
            $graphics->setColor_1($this->countedPartsBorder);
            $graphics->drawRect_4(\JR::i32($lastWidth - (\JR::i32(self::$XXStringWidth + $this->dropSize))), 40, \JR::i32(self::$XXStringWidth + $this->dropSize), \JR::i32((\JR::i32($count * $this->height)) + 3));
        }
    }
    public function paintThreed_1($graphics) {
    }
}

\org\allbinary\game\part\CountedLayersHudPaintable::jclinit();

