<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\gd\resource;

class GDResources extends \java\lang\Object_ {
    public $resourceStringArray = null;
    public $currentLayoutRequiredTotal = 0;
    public static $jci_GDResources = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GDResources) {
            return;
        }
        self::$jci_GDResources = true;
        self::$instance = (new \org\allbinary\game\gd\resource\GDResources())->jinit_GDResources_0();
    }

    public function initFields_GDResources() {
        $this->resourceStringArray = \JR::arr([]);
        return $this;
    }

    public function jinit_GDResources_0() {
        $this->jinit_Object_0();
        $this->initFields_GDResources();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\gd\resource\GDResources::jclinit();

