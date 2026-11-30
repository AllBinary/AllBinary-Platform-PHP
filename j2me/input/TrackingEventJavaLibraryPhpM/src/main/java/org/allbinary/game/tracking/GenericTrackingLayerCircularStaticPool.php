<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\tracking;

class GenericTrackingLayerCircularStaticPool extends \org\allbinary\layer\AllBinaryLayerCircularPool {
    public static $jci_GenericTrackingLayerCircularStaticPool = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_GenericTrackingLayerCircularStaticPool) {
            return;
        }
        self::$jci_GenericTrackingLayerCircularStaticPool = true;
        self::$SINGLETON = (new \org\allbinary\game\tracking\GenericTrackingLayerCircularStaticPool())->jinit_GenericTrackingLayerCircularStaticPool_0();
    }

    public function initFields_GenericTrackingLayerCircularStaticPool() {
        return $this;
    }
    public function jinit_GenericTrackingLayerCircularStaticPool_0() {
        $this->jinit_AllBinaryLayerCircularPool_0();
        $this->initFields_GenericTrackingLayerCircularStaticPool();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\game\tracking\GenericTrackingLayerCircularStaticPool::jclinit();

