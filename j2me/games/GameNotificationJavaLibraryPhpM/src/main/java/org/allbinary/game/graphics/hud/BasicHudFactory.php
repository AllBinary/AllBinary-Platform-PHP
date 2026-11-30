<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\graphics\hud;

class BasicHudFactory extends \java\lang\Object_ {
    public $DIRECTION_EXCEPTION = null;
    public $VERTICAL = 0;
    public $HORIZONTAL = 0;
    public $BOTTOMLEFT = 0;
    public $BOTTOMRIGHT = 0;
    public $TOPLEFT = 0;
    public $TOPRIGHT = 0;
    public $BOTTOMCENTER = 0;
    public $TOPCENTER = 0;
    public $ABSOLUTE = 0;
    public static $jci_BasicHudFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicHudFactory) {
            return;
        }
        self::$jci_BasicHudFactory = true;
        self::$instance = (new \org\allbinary\game\graphics\hud\BasicHudFactory())->jinit_BasicHudFactory_0();
    }

    public function initFields_BasicHudFactory() {
        $this->DIRECTION_EXCEPTION = 'Only Horizontal Direction is Allowed Currently';
        $this->VERTICAL = 0;
        $this->HORIZONTAL = 1;
        $this->BOTTOMLEFT = 0;
        $this->BOTTOMRIGHT = 1;
        $this->TOPLEFT = 2;
        $this->TOPRIGHT = 3;
        $this->BOTTOMCENTER = 4;
        $this->TOPCENTER = 5;
        $this->ABSOLUTE = 6;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_BasicHudFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicHudFactory();
        return $this;
    }
}

\org\allbinary\game\graphics\hud\BasicHudFactory::jclinit();

