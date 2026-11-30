<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class TechnologyRTSInterfaceImageItem extends \org\allbinary\graphics\form\item\ABCustomImageItem implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $rtsInterface = null;
    public $primitiveLongUtil = null;
    public $LEVEL = null;
    public $COST = null;
    public $DOLLAR = null;
    public $myFontProcessor = null;
    public $costString = null;
    public $costLength = 0;
    public $levelString = null;
    public $levelLength = 0;
    public $adjustedCostLabelY = 0;
    public $adjustedCostX = 0;
    public $adjustedCostY = 0;
    public $adjustedLevelX = 0;
    public $adjustedLevelY = 0;
    public static $jci_TechnologyRTSInterfaceImageItem = false;

    public static function jclinit() {
        if (self::$jci_TechnologyRTSInterfaceImageItem) {
            return;
        }
        self::$jci_TechnologyRTSInterfaceImageItem = true;
    }

    public function initFields_TechnologyRTSInterfaceImageItem() {
        $this->primitiveLongUtil = \org\allbinary\logic\math\PrimitiveLongUtil::createPowerOfTen_1(10000);
        $this->LEVEL = 'Level';
        $this->COST = 'Cost';
        $this->DOLLAR = '$';
        $this->myFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->costString = \org\allbinary\logic\java\character\CharArrayFactory::getInstance_0()->getZeroCharArray_0();
        $this->levelString = \org\allbinary\logic\java\character\CharArrayFactory::getInstance_0()->getZeroCharArray_0();
        return $this;
    }
    public function jinit_TechnologyRTSInterfaceImageItem_6($label, $img, $layout, $altText, $basicColor, $rtsInterface) {
        $this->jinit_ABCustomImageItem_6($label, $img, $layout, $altText, $basicColor, 0);
        $this->initFields_TechnologyRTSInterfaceImageItem();
        $this->rtsInterface = $rtsInterface;
        $this->update_0();
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $fontHeight = $font->getHeight_0();
        $imageHeight = 0;
        $image = $this->getImage_0();
        if ((!\JR::same($image, \javax\microedition\lcdui\NullImage::$NULL_IMAGE))) {
            $imageHeight = $image->getHeight_0();
        }
        $this->adjustedCostLabelY = \JR::arith('MINUS', \JR::arith('PLUS', (-$this->yOffset), $imageHeight), (\JR::i32(3 * $fontHeight)));
        $this->adjustedCostY = \JR::arith('MINUS', \JR::arith('PLUS', (-$this->yOffset), $imageHeight), (\JR::i32(2 * $fontHeight)));
        $this->adjustedCostX = \JR::i32(2 + (\JR::i32(\JS::length_0($this->DOLLAR) * (\JR::i32($fontHeight - 1)))));
        $this->adjustedLevelY = \JR::arith('MINUS', \JR::arith('PLUS', (-$this->yOffset), $imageHeight), $fontHeight);
        $this->adjustedLevelX = \JR::i32(2 + (\JR::i32(\JS::length_0($this->LEVEL) * (\JR::i32($fontHeight - 1)))));
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function getRtsInterface_0() {
        return $this->rtsInterface;
    }
    public function update_0() {
        $this->costString = $this->primitiveLongUtil->getCharArray_1($this->getRtsInterface_0()->getUpgradeCost_0());
        $this->levelString = $this->primitiveLongUtil->getCharArray_1($this->getRtsInterface_0()->getLevel_0());
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->myFontProcessor->process_1($graphics);
        parent::paintXY_3($graphics, $x, $y);
        $xa = \JR::i32($x + 2);
        $graphics->drawString_4($this->COST, $xa, \JR::i32($y + $this->adjustedCostLabelY), 0);
        $graphics->drawString_4($this->DOLLAR, $xa, \JR::i32($y + $this->adjustedCostY), 0);
        $graphics->drawChars_6($this->costString, 0, $this->costLength, \JR::i32($x + $this->adjustedCostX), \JR::i32($y + $this->adjustedCostY), 0);
        $graphics->drawString_4($this->LEVEL, $xa, \JR::i32($y + $this->adjustedLevelY), 0);
        $graphics->drawChars_6($this->levelString, 0, $this->levelLength, \JR::i32($x + $this->adjustedLevelX), \JR::i32($y + $this->adjustedLevelY), 0);
    }
}

\org\allbinary\game\layer\TechnologyRTSInterfaceImageItem::jclinit();

