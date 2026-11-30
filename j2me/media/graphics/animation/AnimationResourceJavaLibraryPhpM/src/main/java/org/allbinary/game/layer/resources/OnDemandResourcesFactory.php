<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\resources;

class OnDemandResourcesFactory extends \java\lang\Object_ {
    public static $jci_OnDemandResourcesFactory = false;

    public static function jclinit() {
        if (self::$jci_OnDemandResourcesFactory) {
            return;
        }
        self::$jci_OnDemandResourcesFactory = true;
    }

    public function initFields_OnDemandResourcesFactory() {
        return $this;
    }

    public function jinit_OnDemandResourcesFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OnDemandResourcesFactory();
        return $this;
    }
    public function size_0() {
        return 0;
    }
    public function remove_1($layerId) {
        return \org\allbinary\game\layer\resources\OnDemandResources::$NULL_ON_DEMAND_RESOURCES;
    }
}

\org\allbinary\game\layer\resources\OnDemandResourcesFactory::jclinit();

