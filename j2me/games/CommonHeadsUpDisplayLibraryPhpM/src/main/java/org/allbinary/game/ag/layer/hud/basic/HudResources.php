<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\hud\basic;

class HudResources extends \java\lang\Object_ {
    public $RESOURCE_LIFE = null;
    public $RESOURCE_HEALTH = null;
    public static $jci_HudResources = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HudResources) {
            return;
        }
        self::$jci_HudResources = true;
        self::$instance = (new \org\allbinary\game\ag\layer\hud\basic\HudResources())->jinit_HudResources_0();
    }

    public function initFields_HudResources() {
        $this->RESOURCE_LIFE = '/hud_life_10_by_10.png';
        $this->RESOURCE_HEALTH = '/hud_health_10_by_10.png';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_HudResources_0() {
        $this->jinit_Object_0();
        $this->initFields_HudResources();
        return $this;
    }
}

\org\allbinary\game\ag\layer\hud\basic\HudResources::jclinit();

