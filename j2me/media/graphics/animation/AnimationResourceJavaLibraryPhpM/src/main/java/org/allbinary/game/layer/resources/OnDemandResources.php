<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\resources;

class OnDemandResources extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_OnDemandResources = false;
    public static $NULL_ON_DEMAND_RESOURCES = null;

    public static function jclinit() {
        if (self::$jci_OnDemandResources) {
            return;
        }
        self::$jci_OnDemandResources = true;
        self::$NULL_ON_DEMAND_RESOURCES = (new \org\allbinary\game\layer\resources\OnDemandResources())->jinit_OnDemandResources_0();
    }

    public function initFields_OnDemandResources() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OnDemandResources_0() {
        $this->jinit_Object_0();
        $this->initFields_OnDemandResources();
        return $this;
    }
    public function waitFor_0() {
    }
    public function init_0() {
    }
    public function initAt_5($imageCache, $resourceAnimationInterfaceFactoryInterfaceFactory, $portion, $loadingString, $index) {
        return 0;
    }
}

\org\allbinary\game\layer\resources\OnDemandResources::jclinit();

