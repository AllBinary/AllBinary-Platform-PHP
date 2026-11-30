<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\geological\resources;

class ResourceWaypointLayer extends \org\allbinary\game\layer\waypoint\WaypointLayer {
    public static $jci_ResourceWaypointLayer = false;

    public static function jclinit() {
        if (self::$jci_ResourceWaypointLayer) {
            return;
        }
        self::$jci_ResourceWaypointLayer = true;
    }

    public function initFields_ResourceWaypointLayer() {
        return $this;
    }
    public function jinit_ResourceWaypointLayer_10($remoteInfo, $parentLayer, $groupInterface, $rootName, $name, $animationInterfaceFactoryInterface, $proceduralAnimationInterfaceFactoryInterface, $rectangle, $x, $y) {
        $this->jinit_WaypointLayer_10($remoteInfo, $parentLayer, $groupInterface, $rootName, $name, $animationInterfaceFactoryInterface, $proceduralAnimationInterfaceFactoryInterface, $rectangle, $x, $y);
        $this->initFields_ResourceWaypointLayer();
        return $this;
    }
    public function createHudPaintable_0() {
        $rtsLayerHudPaintable = \org\allbinary\game\layer\geological\resources\GeologicalResourceInfoHudPaintableSingleton::getInstance_0();
        $rtsLayerHudPaintable->setBasicColorP_1($this->allBinaryGameLayerManagerP->getForegroundBasicColor_0());
        $rtsLayerHudPaintable->setRtsLayer_1($this);
        return $rtsLayerHudPaintable;
    }
    public function getHudPaintable_0() {
        $rtsLayerHudPaintable = \org\allbinary\game\layer\geological\resources\GeologicalResourceInfoHudPaintableSingleton::getInstance_0();
        return $rtsLayerHudPaintable;
    }
}

\org\allbinary\game\layer\geological\resources\ResourceWaypointLayer::jclinit();

