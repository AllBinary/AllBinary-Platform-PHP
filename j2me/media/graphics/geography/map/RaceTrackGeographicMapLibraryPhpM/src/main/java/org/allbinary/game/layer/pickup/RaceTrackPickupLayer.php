<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\pickup;

class RaceTrackPickupLayer extends \org\allbinary\game\layer\pickup\PickupLayer {
    public $viewPositionEventHandler = null;
    public static $jci_RaceTrackPickupLayer = false;
    public static $NAME = 'RaceTrackPickupLayer';

    public static function jclinit() {
        if (self::$jci_RaceTrackPickupLayer) {
            return;
        }
        self::$jci_RaceTrackPickupLayer = true;
    }

    public function initFields_RaceTrackPickupLayer() {
        $this->viewPositionEventHandler = \org\allbinary\view\event\ViewPositionEventHandler::getInstance_0();
        return $this;
    }
    public function jinit_RaceTrackPickupLayer_0() {
        $this->jinit_PickupLayer_7(self::$NAME, \org\allbinary\game\multiplayer\layer\RemoteInfo::$REMOTE_INFO, 0, \org\allbinary\game\layer\pickup\CountedPickedUpLayerInterfaceFactory::$NULL_COUNTED_PICKUP_LAYER_FACTORY, \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0), (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO, 0, 0), (new \org\allbinary\game\view\TileLayerPositionIntoViewPosition())->jinit_TileLayerPositionIntoViewPosition_0());
        $this->initFields_RaceTrackPickupLayer();
        return $this;
    }
    public function setTiledLayer_1($tiledLayer) {
        $viewPosition = $this->getViewPosition_0();
        $viewPosition->setTiledLayer_1($tiledLayer);
        $this->viewPositionEventHandler->addListener_1($this);
    }
    public function setDestroyed_1($destroyed) {
        parent::setDestroyed_1($destroyed);
        if ($this->isDestroyed_0()) {
            $this->viewPositionEventHandler->removeListener_1($this);
        }
    }
}

\org\allbinary\game\layer\pickup\RaceTrackPickupLayer::jclinit();

