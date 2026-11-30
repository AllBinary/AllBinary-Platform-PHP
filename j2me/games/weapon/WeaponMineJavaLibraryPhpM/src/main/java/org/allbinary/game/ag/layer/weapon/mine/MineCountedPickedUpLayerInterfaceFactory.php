<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\weapon\mine;

class MineCountedPickedUpLayerInterfaceFactory extends \org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactory {
    public $weaponLayerCircularStaticPool = null;
    public $weaponProperties = null;
    public $smallIntegerSingletonFactory = null;
    public static $jci_MineCountedPickedUpLayerInterfaceFactory = false;
    public static $pickedUpLayerInterfaceFactoryInterface = null;

    public static function jclinit() {
        if (self::$jci_MineCountedPickedUpLayerInterfaceFactory) {
            return;
        }
        self::$jci_MineCountedPickedUpLayerInterfaceFactory = true;
        self::$pickedUpLayerInterfaceFactoryInterface = \org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactory::$NULL_COUNTED_PICKUP_LAYER_FACTORY;
    }

    public function initFields_MineCountedPickedUpLayerInterfaceFactory() {
        $this->weaponLayerCircularStaticPool = \org\allbinary\game\ag\layer\weapon\mine\MineLayerCircularStaticPool::getInstance_0();
        $this->weaponProperties = (new \org\allbinary\game\combat\weapon\WeaponProperties())->jinit_WeaponProperties_5(-1, -1, 0, 8000, \JR::i16(10));
        $this->smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
        return $this;
    }
    public static function init_0() {
        self::$pickedUpLayerInterfaceFactoryInterface = (new \org\allbinary\game\ag\layer\weapon\mine\MineCountedPickedUpLayerInterfaceFactory())->jinit_MineCountedPickedUpLayerInterfaceFactory_0();
    }
    public function jinit_MineCountedPickedUpLayerInterfaceFactory_0() {
        $this->jinit_CountedPickedUpLayerInterfaceFactory_3(\org\allbinary\game\layer\pickup\PickedUpLayerTypeFactory::getInstance_0()->MINE, \org\allbinary\game\layer\pickup\IconLayerFactory::getInstance_3(\org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory::getInstance_0()->get_1(\org\allbinary\game\ag\layer\weapon\mine\MineWeaponResources::getInstance_0()->DROP_ICON_RESOURCE)->getInstance_1(0), 10, 10), \org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory::getInstance_0()->get_1(\org\allbinary\game\ag\layer\weapon\mine\MineWeaponResources::getInstance_0()->DROP_RESOURCE)->getInstance_1(0));
        $this->initFields_MineCountedPickedUpLayerInterfaceFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$pickedUpLayerInterfaceFactoryInterface;
    }
    public function getTotal_0() {
        return 3;
    }
    public function getNextInstance_4($hashtable, $x, $y, $z) {
        $sourceLayerInterface = $hashtable->get_1($this->smallIntegerSingletonFactory->getAt_1(0));
        $angle = $hashtable->get_1($this->smallIntegerSingletonFactory->getAt_1(1));
        $scoreableInterface = $sourceLayerInterface;
        return $this->weaponLayerCircularStaticPool->getInstanceWeaponLayer_8($sourceLayerInterface, $x, $y, $z, \JN::intValue_0($angle), 0, $this->weaponProperties, $scoreableInterface);
    }
}

\org\allbinary\game\ag\layer\weapon\mine\MineCountedPickedUpLayerInterfaceFactory::jclinit();

