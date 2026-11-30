<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\pickup;

class FallingPickupLayer extends \org\allbinary\game\layer\pickup\PickupLayer implements \org\allbinary\game\tick\TickableInterface {
    public static $jci_FallingPickupLayer = false;
    public static $NAME = 'FallingPickupLayer';

    public static function jclinit() {
        if (self::$jci_FallingPickupLayer) {
            return;
        }
        self::$jci_FallingPickupLayer = true;
    }

    public function initFields_FallingPickupLayer() {
        return $this;
    }
    public function jinit_FallingPickupLayer_1($remoteInfo) {
        $this->jinit_PickupLayer_7(self::$NAME, $remoteInfo, 0, \org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactory::$NULL_COUNTED_PICKUP_LAYER_FACTORY, \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0), (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO, 0, 0), \org\allbinary\view\ViewPosition::getInstanceD_0());
        $this->initFields_FallingPickupLayer();
        return $this;
    }
    public function processTick_1($allBinaryLayerManager) {
        $this->setPosition_3($this->x, \JR::arith('PLUS', $this->y, 1), $this->z);
    }
    public function implmentsTickableInterface_0() {
        return true;
    }
}

\org\allbinary\game\ag\layer\pickup\FallingPickupLayer::jclinit();

