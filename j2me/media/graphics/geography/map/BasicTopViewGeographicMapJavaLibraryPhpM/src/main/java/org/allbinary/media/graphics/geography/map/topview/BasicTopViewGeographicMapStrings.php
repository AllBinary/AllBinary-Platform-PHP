<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\graphics\geography\map\topview;

class BasicTopViewGeographicMapStrings extends \java\lang\Object_ {
    public $DEFAULT = null;
    public $OTHER = null;
    public $WALL = null;
    public $OFF_MAP = null;
    public $FLOOR = null;
    public $DOOR = null;
    public $STAIRS_UP = null;
    public $STAIRS_DOWN = null;
    public static $jci_BasicTopViewGeographicMapStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicTopViewGeographicMapStrings) {
            return;
        }
        self::$jci_BasicTopViewGeographicMapStrings = true;
        self::$instance = (new \org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapStrings())->jinit_BasicTopViewGeographicMapStrings_0();
    }

    public function initFields_BasicTopViewGeographicMapStrings() {
        $this->DEFAULT = 'Default';
        $this->OTHER = 'Other';
        $this->WALL = 'Wall';
        $this->OFF_MAP = 'OffMap';
        $this->FLOOR = 'Floor';
        $this->DOOR = 'Door';
        $this->STAIRS_UP = 'StairsUp';
        $this->STAIRS_DOWN = 'StairsDown';
        return $this;
    }

    public function jinit_BasicTopViewGeographicMapStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicTopViewGeographicMapStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\media\graphics\geography\map\topview\BasicTopViewGeographicMapStrings::jclinit();

