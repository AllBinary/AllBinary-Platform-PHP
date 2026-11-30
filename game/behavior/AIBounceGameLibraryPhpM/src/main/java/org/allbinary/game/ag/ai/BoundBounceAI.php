<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class BoundBounceAI extends \org\allbinary\game\ai\BasicAI {
    public $currentRelativeAngle = 0;
    public $layerBounds = null;
    public $boundsVisitorInterface = null;
    public static $jci_BoundBounceAI = false;

    public static function jclinit() {
        if (self::$jci_BoundBounceAI) {
            return;
        }
        self::$jci_BoundBounceAI = true;
    }

    public function initFields_BoundBounceAI() {
        $this->currentRelativeAngle = 0;
        return $this;
    }
    public function jinit_BoundBounceAI_4($ownerLayerInterface, $gameInput, $layerBounds, $boundsVisitorInterface) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_BoundBounceAI();
        $this->layerBounds = $layerBounds;
        $this->boundsVisitorInterface = $boundsVisitorInterface;
        return $this;
    }
    public function paint_1($graphics) {
        $rectange = $this->layerBounds->getRectangleP_0();
        $graphics->drawRect_4($rectange->getPoint_0()->getX_0(), $rectange->getPoint_0()->getY_0(), $rectange->getWidth_0(), $rectange->getHeight_0());
    }
    public function processAI_1($allBinaryLayerManager) {
        $this->layerBounds->visit_1($this->boundsVisitorInterface);
    }
}

\org\allbinary\game\ag\ai\BoundBounceAI::jclinit();

