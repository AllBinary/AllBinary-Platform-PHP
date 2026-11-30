<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class LockedResources extends \java\lang\Object_ {
    public $LOCKED_DEMO_GAME_FEATURE_RESOURCE = null;
    public static $jci_LockedResources = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LockedResources) {
            return;
        }
        self::$jci_LockedResources = true;
        self::$instance = (new \org\allbinary\logic\system\security\licensing\LockedResources())->jinit_LockedResources_0();
    }

    public function initFields_LockedResources() {
        $this->LOCKED_DEMO_GAME_FEATURE_RESOURCE = '/locked_demo_game_feature_64_by_64.png';
        return $this;
    }

    public function jinit_LockedResources_0() {
        $this->jinit_Object_0();
        $this->initFields_LockedResources();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\system\security\licensing\LockedResources::jclinit();

