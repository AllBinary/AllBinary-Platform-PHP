<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\tracking;

class TrackingEventCircularStaticPool extends \java\lang\Object_ {
    public $EVENT_POOL = null;
    public static $jci_TrackingEventCircularStaticPool = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TrackingEventCircularStaticPool) {
            return;
        }
        self::$jci_TrackingEventCircularStaticPool = true;
        self::$instance = (new \org\allbinary\game\tracking\TrackingEventCircularStaticPool())->jinit_TrackingEventCircularStaticPool_0();
    }

    public function initFields_TrackingEventCircularStaticPool() {
        $this->EVENT_POOL = (new \org\allbinary\logic\util\event\AllBinaryEventCircularPool())->jinit_AllBinaryEventCircularPool_1(20);
        return $this;
    }

    public function jinit_TrackingEventCircularStaticPool_0() {
        $this->jinit_Object_0();
        $this->initFields_TrackingEventCircularStaticPool();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function init_0() {
        $this->EVENT_POOL->initAllBinaryEventCircularPool_1((new \org\allbinary\game\tracking\TrackingEventFactory())->jinit_TrackingEventFactory_0());
    }
    public function getNextInstance_1($layerInterface) {
        $trackingEvent = $this->EVENT_POOL->getNextInstance_0();
        $trackingEvent->setLayerInterfaceForCircularStaticPool_1($layerInterface);
        return $trackingEvent;
    }
}

\org\allbinary\game\tracking\TrackingEventCircularStaticPool::jclinit();

