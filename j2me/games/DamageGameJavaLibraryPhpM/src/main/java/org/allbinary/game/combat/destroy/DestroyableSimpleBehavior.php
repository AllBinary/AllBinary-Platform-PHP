<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat\destroy;

class DestroyableSimpleBehavior extends \org\allbinary\game\combat\destroy\DestroyableBaseBehavior {
    public $ownerLayer = null;
    public $destroyed = false;
    public static $jci_DestroyableSimpleBehavior = false;

    public static function jclinit() {
        if (self::$jci_DestroyableSimpleBehavior) {
            return;
        }
        self::$jci_DestroyableSimpleBehavior = true;
    }

    public function initFields_DestroyableSimpleBehavior() {
        $this->destroyed = false;
        return $this;
    }
    public function jinit_DestroyableSimpleBehavior_1($ownerLayer) {
        $this->jinit_DestroyableBaseBehavior_0();
        $this->initFields_DestroyableSimpleBehavior();
        $this->ownerLayer = $ownerLayer;
        return $this;
    }
    public function isDestroyed_0() {
        return $this->destroyed;
    }
    public function setDestroyed_1($destroyed) {
        $this->destroyed = $destroyed;
        if ($this->isDestroyed_0()) {
            \org\allbinary\game\combat\destroy\DestroyedLayerProcessor::getInstance_0()->add_1($this->ownerLayer);
        }
    }
}

\org\allbinary\game\combat\destroy\DestroyableSimpleBehavior::jclinit();

