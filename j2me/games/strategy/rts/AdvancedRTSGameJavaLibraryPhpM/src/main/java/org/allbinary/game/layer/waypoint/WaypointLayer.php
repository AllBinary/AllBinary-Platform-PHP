<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class WaypointLayer extends \org\allbinary\game\layer\AdvancedRTSGameLayer {
    public static $jci_WaypointLayer = false;

    public static function jclinit() {
        if (self::$jci_WaypointLayer) {
            return;
        }
        self::$jci_WaypointLayer = true;
    }

    public function initFields_WaypointLayer() {
        return $this;
    }
    public function jinit_WaypointLayer_10($remoteInfo, $parentLayer, $groupInterface, $rootName, $name, $animationInterfaceFactoryInterface, $proceduralAnimationInterfaceFactoryInterface, $rectangle, $x, $y) {
        $this->jinit_AdvancedRTSGameLayer_18($remoteInfo, $parentLayer, \org\allbinary\game\layer\AdvancedRTSProperties::createProperties_0(), $groupInterface, $rootName, $name, (new \org\allbinary\game\health\Health())->jinit_Health_1(1000), \org\allbinary\game\input\form\NullRTSFormInputFactory::getInstance_0(), $animationInterfaceFactoryInterface, $animationInterfaceFactoryInterface, $animationInterfaceFactoryInterface, $animationInterfaceFactoryInterface, $animationInterfaceFactoryInterface, $proceduralAnimationInterfaceFactoryInterface, $rectangle, $x, $y, (new \org\allbinary\game\view\TileLayerPositionIntoViewPosition())->jinit_TileLayerPositionIntoViewPosition_0());
        $this->initFields_WaypointLayer();
        $this->setCollidableInferface_1((new \org\allbinary\game\layer\waypoint\CollidableWaypointBehavior())->jinit_CollidableWaypointBehavior_1(true));
        $this->getWaypointBehavior_0()->setWaypoint_1((new \org\allbinary\game\layer\waypoint\Waypoint())->jinit_Waypoint_2($this, \org\allbinary\media\audio\AttackSound::getInstance_0()));
        $this->setAnimationInterface_1($this->indexedButShouldBeRotationAnimationInterface);
        return $this;
    }
    public function construct_1($rtsPlayerLayerInterface) {
        $this->percentCompleteP = 100;
        $this->initVisibility_1($rtsPlayerLayerInterface);
    }
    public function paint_1($graphics) {
        if ($this->isVisible_0()) {
            parent::paint_1($graphics);
        }
    }
    public function processTick_1($allBinaryLayerManager) {
        try {
            $this->indexedButShouldBeRotationAnimationInterface->nextFrame_0();
        } catch (\Throwable $jxN79852) {
            $jcN79852 = \JR::caught($jxN79852);
            if (($jcN79852 instanceof \java\lang\Exception)) {
                $e = $jcN79852;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'processTick', $e);
            } else {
                throw $jxN79852;
            }
        }
    }
    public function damage_2($damage, $damageType) {
    }
    public function getDamage_1($damageType) {
        return 0;
    }
    public function setDestroyed_1($destroyed) {
        parent::setDestroyed_1($destroyed);
        if ($this->isDestroyed_0()) {
            \org\allbinary\game\layer\waypoint\WaypointCellPositionHistory::getInstance_0()->removeLayer_1($this);
        }
    }
    public function getType_0() {
        return \org\allbinary\game\layer\waypoint\WaypointLayer::getStaticType_0();
    }
    public static function getStaticType_0() {
        return 4;
    }
    public function isSelfUpgradeable_0() {
        return false;
    }
}

\org\allbinary\game\layer\waypoint\WaypointLayer::jclinit();

