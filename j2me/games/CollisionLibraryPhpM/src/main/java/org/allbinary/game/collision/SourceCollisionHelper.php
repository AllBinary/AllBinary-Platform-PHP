<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class SourceCollisionHelper extends \org\allbinary\game\collision\CollisionHelper {
    public static $jci_SourceCollisionHelper = false;

    public static function jclinit() {
        if (self::$jci_SourceCollisionHelper) {
            return;
        }
        self::$jci_SourceCollisionHelper = true;
    }

    public function initFields_SourceCollisionHelper() {
        return $this;
    }
    public function jinit_SourceCollisionHelper_1($layerInterface) {
        $this->jinit_CollisionHelper_1($layerInterface);
        $this->initFields_SourceCollisionHelper();
        return $this;
    }
    public function isCollidable_1($layerInterface) {
        if ((!\JR::same($this->sourceLayerInterface, $layerInterface))) {
            return true;
        }
        return false;
    }
}

\org\allbinary\game\collision\SourceCollisionHelper::jclinit();

