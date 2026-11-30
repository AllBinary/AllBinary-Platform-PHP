<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat\damage;

class ExplosionResources extends \java\lang\Object_ {
    public $EXPLOSION_90_RESOURCE = null;
    public $EXPLOSION_60_RESOURCE = null;
    public $HALF_EXPLOSION_RESOURCE = null;
    public $THIRD_EXPLOSION_RESOURCE = null;
    public static $jci_ExplosionResources = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ExplosionResources) {
            return;
        }
        self::$jci_ExplosionResources = true;
        self::$instance = (new \org\allbinary\game\combat\damage\ExplosionResources())->jinit_ExplosionResources_0();
    }

    public function initFields_ExplosionResources() {
        $this->EXPLOSION_90_RESOURCE = '/explosion_sprite_90_by_90.png';
        $this->EXPLOSION_60_RESOURCE = '/explosion_sprite_60_by_60.png';
        $this->HALF_EXPLOSION_RESOURCE = '/explosion_sprite_30_by_30.png';
        $this->THIRD_EXPLOSION_RESOURCE = '/explosion_sprite_15_by_15.png';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ExplosionResources_0() {
        $this->jinit_Object_0();
        $this->initFields_ExplosionResources();
        return $this;
    }
}

\org\allbinary\game\combat\damage\ExplosionResources::jclinit();

