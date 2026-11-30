<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision\layer;

class CollidableInterfaceLayerProcessor extends \org\allbinary\layer\LayerProcessor {
    public static $jci_CollidableInterfaceLayerProcessor = false;

    public static function jclinit() {
        if (self::$jci_CollidableInterfaceLayerProcessor) {
            return;
        }
        self::$jci_CollidableInterfaceLayerProcessor = true;
    }

    public function initFields_CollidableInterfaceLayerProcessor() {
        return $this;
    }
    public function jinit_CollidableInterfaceLayerProcessor_0() {
        $this->jinit_LayerProcessor_1((new \org\allbinary\game\collision\layer\CollidableInterfaceLayerManager())->jinit_CollidableInterfaceLayerManager_0());
        $this->initFields_CollidableInterfaceLayerProcessor();
        return $this;
    }
    public function processAt_3($allBinaryLayerManager, $layerInterface, $index) {
        $collidableInterfaceCompositeInterface = $layerInterface;
        if ($collidableInterfaceCompositeInterface->getCollidableInferface_0()->isCollidable_1($collidableInterfaceCompositeInterface)) {
            \org\allbinary\game\collision\layer\AllBinaryCollisionManager::getInstance_0()->process_3($this->getLayerManager_0(), $collidableInterfaceCompositeInterface, $index);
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

\org\allbinary\game\collision\layer\CollidableInterfaceLayerProcessor::jclinit();

