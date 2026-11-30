<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class VisualWaypointLayer extends \org\allbinary\game\layer\waypoint\WaypointLayer {
    public static $jci_VisualWaypointLayer = false;

    public static function jclinit() {
        if (self::$jci_VisualWaypointLayer) {
            return;
        }
        self::$jci_VisualWaypointLayer = true;
    }

    public function initFields_VisualWaypointLayer() {
        return $this;
    }
    public function jinit_VisualWaypointLayer_10($remoteInfo, $parentLayer, $groupInterface, $rootName, $name, $animationInterfaceFactoryInterface, $proceduralAnimationInterfaceFactoryInterface, $rectangle, $x, $y) {
        $this->jinit_WaypointLayer_10($remoteInfo, $parentLayer, $groupInterface, $rootName, $name, $animationInterfaceFactoryInterface, $proceduralAnimationInterfaceFactoryInterface, $rectangle, $x, $y);
        $this->initFields_VisualWaypointLayer();
        return $this;
    }
    public function createHudPaintable_0() {
        $rtsLayerHudPaintable = \org\allbinary\game\layer\waypoint\WaypointInfoHudPaintableSingleton::getInstance_0();
        $rtsLayerHudPaintable->setBasicColorP_1($this->allBinaryGameLayerManagerP->getForegroundBasicColor_0());
        $rtsLayerHudPaintable->setRtsLayer_1($this);
        return $rtsLayerHudPaintable;
    }
    public function getHudPaintable_0() {
        $rtsLayerHudPaintable = \org\allbinary\game\layer\waypoint\WaypointInfoHudPaintableSingleton::getInstance_0();
        return $rtsLayerHudPaintable;
    }
}

\org\allbinary\game\layer\waypoint\VisualWaypointLayer::jclinit();

