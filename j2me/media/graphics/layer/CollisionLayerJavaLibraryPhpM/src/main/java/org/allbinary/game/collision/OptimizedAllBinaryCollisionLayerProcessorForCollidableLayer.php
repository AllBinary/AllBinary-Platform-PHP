<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class OptimizedAllBinaryCollisionLayerProcessorForCollidableLayer extends \org\allbinary\layer\LayerProcessor {
    public static $jci_OptimizedAllBinaryCollisionLayerProcessorForCollidableLayer = false;

    public static function jclinit() {
        if (self::$jci_OptimizedAllBinaryCollisionLayerProcessorForCollidableLayer) {
            return;
        }
        self::$jci_OptimizedAllBinaryCollisionLayerProcessorForCollidableLayer = true;
    }

    public function initFields_OptimizedAllBinaryCollisionLayerProcessorForCollidableLayer() {
        return $this;
    }
    public function jinit_OptimizedAllBinaryCollisionLayerProcessorForCollidableLayer_0() {
        $this->jinit_LayerProcessor_1((new \org\allbinary\game\collision\OptimizedAllBinaryCollisionLayerManager())->jinit_OptimizedAllBinaryCollisionLayerManager_0());
        $this->initFields_OptimizedAllBinaryCollisionLayerProcessorForCollidableLayer();
        return $this;
    }
    public function processAt_3($allBinaryLayerManager, $layerInterface, $startIndex) {
        $collidableInterfaceCompositeInterface = $layerInterface;
        $collidableBase = $collidableInterfaceCompositeInterface->getCollidableInferface_0();
        if ($collidableBase->isCollidable_1($collidableInterfaceCompositeInterface)) {
            $layerManager = $this->getLayerManager_0();
            $size = $layerManager->getSize_0();
            $collidableInterfaceCompositeInterface2 = null;
            $collidableBase2 = null;
            $index = \JR::i32($startIndex + 1);
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $collidableInterfaceCompositeInterface2 = $layerManager->getLayerAt_1($index);
                $collidableBase2 = $collidableInterfaceCompositeInterface2->getCollidableInferface_0();
                if (($collidableBase2->isCollidable_1($collidableInterfaceCompositeInterface) && $collidableBase->isCollision_2($collidableInterfaceCompositeInterface, $collidableInterfaceCompositeInterface2))) {
                    $collidableBase->collide_2($collidableInterfaceCompositeInterface, $collidableInterfaceCompositeInterface2);
                    $collidableBase2->collide_2($collidableInterfaceCompositeInterface2, $collidableInterfaceCompositeInterface);
                }
            }
        }
    }
    public function isProcessorLayer_1($layerInterface) {
        if ($layerInterface->implmentsCollidableInterface_0()) {
            return true;
        } else {
            return false;
        }
    }
}

\org\allbinary\game\collision\OptimizedAllBinaryCollisionLayerProcessorForCollidableLayer::jclinit();

