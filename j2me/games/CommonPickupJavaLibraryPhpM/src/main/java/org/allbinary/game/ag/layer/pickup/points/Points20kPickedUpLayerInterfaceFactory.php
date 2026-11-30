<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\pickup\points;

class Points20kPickedUpLayerInterfaceFactory extends \org\allbinary\game\layer\pickup\PickedUpLayerInterfaceFactory implements \org\allbinary\game\layer\pickup\PickupProcessorInterface {
    public $pool = null;
    public static $jci_Points20kPickedUpLayerInterfaceFactory = false;
    public static $pickedUpLayerInterfaceFactoryInterface = null;

    public static function jclinit() {
        if (self::$jci_Points20kPickedUpLayerInterfaceFactory) {
            return;
        }
        self::$jci_Points20kPickedUpLayerInterfaceFactory = true;
        self::$pickedUpLayerInterfaceFactoryInterface = \org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactory::$NULL_COUNTED_PICKUP_LAYER_FACTORY;
    }

    public function initFields_Points20kPickedUpLayerInterfaceFactory() {
        $this->pool = (new \org\allbinary\game\ag\layer\pickup\points\PointsLayerCircularStaticPool())->jinit_PointsLayerCircularStaticPool_2((new \org\allbinary\game\ag\layer\pickup\points\PointsLayerFactory())->jinit_PointsLayerFactory_1(\JR::i32(\org\allbinary\game\configuration\GameConfigurationUtil::getInstance_0()->getCompetitionValue_0() * 20000)), 1);
        return $this;
    }
    public static function init_0() {
        self::$pickedUpLayerInterfaceFactoryInterface = (new \org\allbinary\game\ag\layer\pickup\points\Points20kPickedUpLayerInterfaceFactory())->jinit_Points20kPickedUpLayerInterfaceFactory_0();
    }
    public function jinit_Points20kPickedUpLayerInterfaceFactory_0() {
        $this->jinit_PickedUpLayerInterfaceFactory_3(\org\allbinary\game\layer\pickup\PickedUpLayerTypeFactory::getInstance_0()->POINTS, \org\allbinary\game\layer\pickup\IconLayerFactory::getInstance_3(\org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory::getInstance_0()->get_1(\org\allbinary\game\ag\layer\pickup\points\PointsResources::getInstance_0()->RESOURCE_2)->getInstance_1(0), 10, 10), \org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory::getInstance_0()->get_1(\org\allbinary\game\ag\layer\pickup\points\PointsResources::getInstance_0()->RESOURCE_2)->getInstance_1(0));
        $this->initFields_Points20kPickedUpLayerInterfaceFactory();
        return $this;
    }
    public function getTotal_0() {
        return 1;
    }
    public static function getInstance_0() {
        return self::$pickedUpLayerInterfaceFactoryInterface;
    }
    public function process_1($sourceLayerInterface) {
        $this->pool->visit_1($sourceLayerInterface);
    }
}

\org\allbinary\game\ag\layer\pickup\points\Points20kPickedUpLayerInterfaceFactory::jclinit();

