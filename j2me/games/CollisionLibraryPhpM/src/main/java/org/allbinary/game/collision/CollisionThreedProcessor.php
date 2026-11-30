<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class CollisionThreedProcessor extends \org\allbinary\game\collision\CollisionProcessor {
    public static $jci_CollisionThreedProcessor = false;

    public static function jclinit() {
        if (self::$jci_CollisionThreedProcessor) {
            return;
        }
        self::$jci_CollisionThreedProcessor = true;
    }

    public function initFields_CollisionThreedProcessor() {
        return $this;
    }

    public function jinit_CollisionThreedProcessor_0() {
        $this->jinit_CollisionProcessor_0();
        $this->initFields_CollisionThreedProcessor();
        return $this;
    }
    public function isCollision_2($myLayer, $myLayer2) {
        if ((((((($myLayer2->getXP_0() >= $myLayer->getX2_0()) || ($myLayer2->getYP_0() >= $myLayer->getY2_0())) || ($myLayer2->getX2_0() <= $myLayer->getXP_0())) || ($myLayer2->getY2_0() <= $myLayer->getYP_0())) || ($myLayer2->getZP_0() < $myLayer->getZ2_0())) || ($myLayer2->getZ2_0() > $myLayer->getZP_0()))) {
            return false;
        } else {
            return true;
        }
    }
}

\org\allbinary\game\collision\CollisionThreedProcessor::jclinit();

