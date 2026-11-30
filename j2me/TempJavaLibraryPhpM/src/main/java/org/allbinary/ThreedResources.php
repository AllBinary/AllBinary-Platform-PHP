<?php
// Generated Code Do Not Modify
namespace org\allbinary;

class ThreedResources extends \java\lang\Object_ {
    public static $jci_ThreedResources = false;
    public static $threedResources = null;

    public static function jclinit() {
        if (self::$jci_ThreedResources) {
            return;
        }
        self::$jci_ThreedResources = true;
        self::$threedResources = (new \org\allbinary\ThreedResources())->jinit_ThreedResources_0();
    }

    public function initFields_ThreedResources() {
        return $this;
    }

    public function jinit_ThreedResources_0() {
        $this->jinit_Object_0();
        $this->initFields_ThreedResources();
        return $this;
    }
    public static function getThreedResources_0() {
        return self::$threedResources;
    }
    public function add_0() {
    }
}

\org\allbinary\ThreedResources::jclinit();

