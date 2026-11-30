<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class CollisionHelper extends \java\lang\Object_ {
    public $sourceLayerInterface = null;
    public static $jci_CollisionHelper = false;

    public static function jclinit() {
        if (self::$jci_CollisionHelper) {
            return;
        }
        self::$jci_CollisionHelper = true;
    }

    public function initFields_CollisionHelper() {
        return $this;
    }
    public function jinit_CollisionHelper_1($sourceLayerInterface) {
        $this->jinit_Object_0();
        $this->initFields_CollisionHelper();
        $this->sourceLayerInterface = $sourceLayerInterface;
        return $this;
    }
    public function isCollidable_1($layerInterface) {
        return true;
    }
    public function getOwnerLayerInterface_0() {
        return $this->sourceLayerInterface;
    }
    public function setOwnerLayerInterface_1($sourceLayerInterface) {
        $this->sourceLayerInterface = $sourceLayerInterface;
    }
}

\org\allbinary\game\collision\CollisionHelper::jclinit();

