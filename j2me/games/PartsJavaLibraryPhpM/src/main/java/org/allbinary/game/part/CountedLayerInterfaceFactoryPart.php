<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\part;

class CountedLayerInterfaceFactoryPart extends \java\lang\Object_ implements \org\allbinary\game\part\PartInterface, \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $updateMyFontProcessor = null;
    public $myFontProcessor = null;
    public $animationInterface = null;
    public $total = 0;
    public $totalString = null;
    public $xOffset = 0;
    public $countedPickedUpLayerInterfaceFactory = null;
    public $primitiveLongUtil = null;
    public static $jci_CountedLayerInterfaceFactoryPart = false;
    public static $NULL_COUNTED_LAYER_INTERFACE_FACTORY = null;

    public static function jclinit() {
        if (self::$jci_CountedLayerInterfaceFactoryPart) {
            return;
        }
        self::$jci_CountedLayerInterfaceFactoryPart = true;
        self::$NULL_COUNTED_LAYER_INTERFACE_FACTORY = (new \org\allbinary\game\part\CountedLayerInterfaceFactoryPart())->jinit_CountedLayerInterfaceFactoryPart_2(0, \org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactory::$NULL_COUNTED_PICKUP_LAYER_FACTORY);
    }

    public function initFields_CountedLayerInterfaceFactoryPart() {
        $this->updateMyFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->myFontProcessor = $this->updateMyFontProcessor;
        $this->animationInterface = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        $this->totalString = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_CHAR_ARRAY;
        $this->countedPickedUpLayerInterfaceFactory = \org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactory::$NULL_COUNTED_PICKUP_LAYER_FACTORY;
        return $this;
    }
    public function jinit_CountedLayerInterfaceFactoryPart_2($total, $countedPickedUpLayerInterfaceFactory) {
        $this->jinit_Object_0();
        $this->initFields_CountedLayerInterfaceFactoryPart();
        $this->primitiveLongUtil = \org\allbinary\logic\math\PrimitiveLongUtil::createPowerOfTen_1(1000);
        $this->init_2($total, $countedPickedUpLayerInterfaceFactory);
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->setXOffset_1(\JR::i32($font->charsWidth_3($this->totalString, 0, $this->primitiveLongUtil->getCurrentTotalDigits_0()) + (\JR::shr($font->getSize_0(), 1))));
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function init_2($total, $countedPickedUpLayerInterfaceFactory) {
        $this->setCountedPickedUpLayerInterfaceFactory_1($countedPickedUpLayerInterfaceFactory);
        $this->total = $total;
    }
    public function getInstance_4($hashtable, $x, $y, $z) {
        if (($this->total > 0)) {
            $this->setTotal_1(\JR::i32($this->total - 1));
            return $this->getCountedPickedUpLayerInterfaceFactory_0()->getNextInstance_4($hashtable, $x, $y, $z);
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No more left. Could use a listener to automatically remove'));
        }
    }
    public function getTotal_0() {
        return $this->total;
    }
    public function setTotal_1($total) {
        $this->total = $total;
        $this->totalString = $this->primitiveLongUtil->getCharArray_1($total);
        $this->myFontProcessor = $this->updateMyFontProcessor;
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
    }
    public function paintThreed_1($graphics) {
    }
    public function getAnimationInterface_0() {
        return $this->animationInterface;
    }
    public function setAnimationInterface_1($animationInterface) {
        $this->animationInterface = $animationInterface;
    }
    public function getXOffset_0() {
        return $this->xOffset;
    }
    public function setXOffset_1($totalStringWidth) {
        $this->xOffset = $totalStringWidth;
    }
    public function getTotalString_0() {
        return $this->totalString;
    }
    public function getCountedPickedUpLayerInterfaceFactory_0() {
        return $this->countedPickedUpLayerInterfaceFactory;
    }
    public function setCountedPickedUpLayerInterfaceFactory_1($countedPickedUpLayerInterfaceFactory) {
        $this->countedPickedUpLayerInterfaceFactory = $countedPickedUpLayerInterfaceFactory;
    }
}

\org\allbinary\game\part\CountedLayerInterfaceFactoryPart::jclinit();

