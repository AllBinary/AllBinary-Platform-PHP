<?php
// Generated Code Do Not Modify
namespace org\allbinary\bounds;

class RectangleLayerBounds extends \org\allbinary\bounds\LayerBounds {
    public static $jci_RectangleLayerBounds = false;

    public static function jclinit() {
        if (self::$jci_RectangleLayerBounds) {
            return;
        }
        self::$jci_RectangleLayerBounds = true;
    }

    public function initFields_RectangleLayerBounds() {
        return $this;
    }
    public function jinit_RectangleLayerBounds_1($rectangle) {
        $this->jinit_LayerBounds_1($rectangle);
        $this->initFields_RectangleLayerBounds();
        return $this;
    }
    public function visit_1($boundsVisitorInterface) {
        if (($boundsVisitorInterface->getX_0() > $this->rectangle->getMaxX_0())) {
            $boundsVisitorInterface->maxX_0();
        }
        if (($boundsVisitorInterface->getY_0() > $this->rectangle->getMaxY_0())) {
            $boundsVisitorInterface->maxY_0();
        }
        if (($boundsVisitorInterface->getX_0() < $this->rectangle->getPoint_0()->getX_0())) {
            $boundsVisitorInterface->minX_0();
        }
        if (($boundsVisitorInterface->getY_0() < $this->rectangle->getPoint_0()->getY_0())) {
            $boundsVisitorInterface->minY_0();
        }
    }
}

\org\allbinary\bounds\RectangleLayerBounds::jclinit();

