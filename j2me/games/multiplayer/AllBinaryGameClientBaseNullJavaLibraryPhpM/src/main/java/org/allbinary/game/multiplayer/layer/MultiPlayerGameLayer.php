<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\multiplayer\layer;

class MultiPlayerGameLayer extends \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer implements \org\allbinary\game\multiplayer\layer\MultiPlayerGameLayerInterface {
    public static $jci_MultiPlayerGameLayer = false;

    public static function jclinit() {
        if (self::$jci_MultiPlayerGameLayer) {
            return;
        }
        self::$jci_MultiPlayerGameLayer = true;
    }

    public function initFields_MultiPlayerGameLayer() {
        return $this;
    }
    public function jinit_MultiPlayerGameLayer_5($remoteInfo, $groupInterface, $name, $layerInfo, $viewPosition) {
        $this->jinit_CollidableDestroyableDamageableLayer_4($groupInterface, $name, $layerInfo, $viewPosition);
        $this->initFields_MultiPlayerGameLayer();
        return $this;
    }
    public function getMultiplayerBehavior_0() {
        return \org\allbinary\game\multiplayer\layer\MultiplayerBehavior::$NULL_MULTIPLAYER_BEHAVIOR;
    }
    public function setPingInfo_1($show) {
    }
    public function setFiring_1($firing) {
    }
    public function getFiring_0() {
        return 0;
    }
}

\org\allbinary\game\multiplayer\layer\MultiPlayerGameLayer::jclinit();

