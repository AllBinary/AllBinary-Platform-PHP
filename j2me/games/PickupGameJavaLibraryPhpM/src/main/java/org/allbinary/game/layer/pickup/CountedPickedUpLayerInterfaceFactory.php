<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\pickup;

class CountedPickedUpLayerInterfaceFactory extends \org\allbinary\game\layer\pickup\PickedUpLayerInterfaceFactory implements \org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactoryInterface {
    public $id = 0;
    public static $jci_CountedPickedUpLayerInterfaceFactory = false;
    public static $NULL_COUNTED_PICKUP_LAYER_FACTORY = null;

    public static function jclinit() {
        if (self::$jci_CountedPickedUpLayerInterfaceFactory) {
            return;
        }
        self::$jci_CountedPickedUpLayerInterfaceFactory = true;
        self::$NULL_COUNTED_PICKUP_LAYER_FACTORY = (new \org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactory())->jinit_CountedPickedUpLayerInterfaceFactory_3(\org\allbinary\game\layer\pickup\PickedUpLayerTypeFactory::getInstance_0()->NONE, \org\allbinary\game\layer\pickup\IconLayer::$NULL_ICON_LAYER, \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0));
    }

    public function initFields_CountedPickedUpLayerInterfaceFactory() {
        return $this;
    }
    public function jinit_CountedPickedUpLayerInterfaceFactory_3($pickeUpLayerType, $iconLayer, $animationInterface) {
        $this->jinit_PickedUpLayerInterfaceFactory_3($pickeUpLayerType, $iconLayer, $animationInterface);
        $this->initFields_CountedPickedUpLayerInterfaceFactory();
        $list = \org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactoryPool::getInstance_0()->getList_0();
        $this->id = $list->size_0();
        $list->add_1($this);
        return $this;
    }
    public function getNextInstance_4($hashtable, $x, $y, $z) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(\org\allbinary\string\CommonStrings::getInstance_0()->NOT_IMPLEMENTED));
    }
    public function getTotal_0() {
        return -1;
    }
    public function getId_0() {
        return $this->id;
    }
}

\org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactory::jclinit();

