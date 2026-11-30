<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision\layer;

class AllBinaryCollisionManager extends \java\lang\Object_ {
    public static $jci_AllBinaryCollisionManager = false;
    public static $allBinaryCollisionManager = null;

    public static function jclinit() {
        if (self::$jci_AllBinaryCollisionManager) {
            return;
        }
        self::$jci_AllBinaryCollisionManager = true;
        self::$allBinaryCollisionManager = (new \org\allbinary\game\collision\layer\AllBinaryCollisionManager())->jinit_AllBinaryCollisionManager_0();
    }

    public function initFields_AllBinaryCollisionManager() {
        return $this;
    }
    public function jinit_AllBinaryCollisionManager_0() {
        $this->jinit_Object_0();
        $this->initFields_AllBinaryCollisionManager();
        return $this;
    }
    public static function getInstance_0() {
        return self::$allBinaryCollisionManager;
    }
    public function process_3($layerManager, $collidableInterfaceCompositeInterface, $startIndex) {
        $size = $layerManager->getSize_0();
        $index = \JR::i32($startIndex + 1);
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $collidableInterfaceCompositeInterface2 = $layerManager->getLayerAt_1($index);
            $this->collide_3($layerManager, $collidableInterfaceCompositeInterface, $collidableInterfaceCompositeInterface2);
        }
    }
    public function collide_3($layerManager, $collidableInterfaceCompositeInterface, $collidableInterfaceCompositeInterface2) {
        $collidableBase2 = $collidableInterfaceCompositeInterface2->getCollidableInferface_0();
        $collidableBase = $collidableInterfaceCompositeInterface->getCollidableInferface_0();
        if ($collidableBase2->isCollidable_1($collidableInterfaceCompositeInterface)) {
            if ($collidableBase->isCollisionInterface_2($collidableInterfaceCompositeInterface, $collidableInterfaceCompositeInterface2)) {
                $collidableBase->collideInterface_2($collidableInterfaceCompositeInterface, $collidableInterfaceCompositeInterface2);
                $collidableBase2->collideInterface_2($collidableInterfaceCompositeInterface, $collidableInterfaceCompositeInterface);
            }
        }
    }
}

\org\allbinary\game\collision\layer\AllBinaryCollisionManager::jclinit();

