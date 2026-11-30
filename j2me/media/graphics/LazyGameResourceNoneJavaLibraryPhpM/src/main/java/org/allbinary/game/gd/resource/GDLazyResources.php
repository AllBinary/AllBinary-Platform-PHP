<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\gd\resource;

class GDLazyResources extends \java\lang\Object_ {
    public $imageResourceWidthArray = null;
    public $imageResourceHeightArray = null;
    public $requiredResourcesBeforeLoadingArray = null;
    public static $jci_GDLazyResources = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GDLazyResources) {
            return;
        }
        self::$jci_GDLazyResources = true;
        self::$instance = (new \org\allbinary\game\gd\resource\GDLazyResources())->jinit_GDLazyResources_0();
    }

    public function initFields_GDLazyResources() {
        $this->imageResourceWidthArray = \JR::arr([]);
        $this->imageResourceHeightArray = \JR::arr([]);
        $this->requiredResourcesBeforeLoadingArray = \JR::arr([]);
        return $this;
    }

    public function jinit_GDLazyResources_0() {
        $this->jinit_Object_0();
        $this->initFields_GDLazyResources();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\gd\resource\GDLazyResources::jclinit();

