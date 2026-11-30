<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class RTSGameStrings extends \java\lang\Object_ {
    public $DRAG_TO_SPOT = null;
    public $NOT_YOURS = null;
    public $NEW_UNIT = null;
    public $NEW_WAYPOINT = null;
    public $BUILDING = null;
    public $UPGRADE = null;
    public $DOWNGRADE = null;
    public $NO_MONEY = null;
    public $SPOT_TAKEN = null;
    public $BUILDING_COLLISION = null;
    public $STRUCTURE_TO_CLOSE = null;
    public $MAP_EDGE = null;
    public $ROAD_COLLISION = null;
    public $SELECT_BUILD_SPOT = null;
    public $BUILD_ON_PATH = null;
    public $DRAGGABLE = null;
    public static $jci_RTSGameStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RTSGameStrings) {
            return;
        }
        self::$jci_RTSGameStrings = true;
        self::$instance = (new \org\allbinary\game\layer\RTSGameStrings())->jinit_RTSGameStrings_0();
    }

    public function initFields_RTSGameStrings() {
        $this->DRAG_TO_SPOT = 'Please Drag';
        $this->NOT_YOURS = 'Not Yours';
        $this->NEW_UNIT = 'New Unit';
        $this->NEW_WAYPOINT = 'New Waypoint';
        $this->BUILDING = 'Building';
        $this->UPGRADE = 'Upgrading';
        $this->DOWNGRADE = 'Downgrading';
        $this->NO_MONEY = 'Not Enough Money';
        $this->SPOT_TAKEN = 'Spot Taken';
        $this->BUILDING_COLLISION = 'Building Collision';
        $this->STRUCTURE_TO_CLOSE = 'Building To Close';
        $this->MAP_EDGE = 'Map Edge';
        $this->ROAD_COLLISION = 'Road Collision';
        $this->SELECT_BUILD_SPOT = 'Select Build Spot';
        $this->BUILD_ON_PATH = 'Not On Path';
        $this->DRAGGABLE = 'Draggable';
        return $this;
    }

    public function jinit_RTSGameStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_RTSGameStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\layer\RTSGameStrings::jclinit();

