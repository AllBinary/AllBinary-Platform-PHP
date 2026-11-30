<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\unit;

class UnitWaypointStrings extends \java\lang\Object_ {
    public $PATHING = null;
    public $WANDERING = null;
    public $THINKING = null;
    public $THINKING_ABOUT_TARGET = null;
    public $TARGET = null;
    public $KILL = null;
    public $STOP = null;
    public $WAYPOINT_DESTROYED_SHORT = null;
    public $WAYPOINT_DESTROYED = null;
    public $ALL_VISITED_SHORT = null;
    public $ALL_VISITED = null;
    public $ALREADY_THERE_SHORT = null;
    public $ALREADY_THERE = null;
    public $NEXT_PATH_NODE = null;
    public $_ALL_VISITED_SHORT = null;
    public $_ALREADY_THERE_SHORT = null;
    public $VISITED_MOST_OF_THE_PATH = null;
    public $RETURNING_AS_WAYPOINT_PATH_LIST = null;
    public static $jci_UnitWaypointStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_UnitWaypointStrings) {
            return;
        }
        self::$jci_UnitWaypointStrings = true;
        self::$instance = (new \org\allbinary\game\layer\unit\UnitWaypointStrings())->jinit_UnitWaypointStrings_0();
    }

    public function initFields_UnitWaypointStrings() {
        $this->PATHING = 'Pathing';
        $this->WANDERING = 'Order?';
        $this->THINKING = 'Thinking';
        $this->THINKING_ABOUT_TARGET = 'Hmmm';
        $this->TARGET = 'Target';
        $this->KILL = 'Kill!';
        $this->STOP = 'Stop';
        $this->WAYPOINT_DESTROYED_SHORT = 'Uh Oh';
        $this->WAYPOINT_DESTROYED = 'Waypoint Destroyed';
        $this->ALL_VISITED_SHORT = 'Arrived';
        $this->ALL_VISITED = 'All Visited';
        $this->ALREADY_THERE_SHORT = 'Again?';
        $this->ALREADY_THERE = 'Already There';
        $this->NEXT_PATH_NODE = (\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->NEXT) . ' Path Node');
        $this->_ALL_VISITED_SHORT = ' Arrived';
        $this->_ALREADY_THERE_SHORT = ' Again?';
        $this->VISITED_MOST_OF_THE_PATH = ' visited most of the path';
        $this->RETURNING_AS_WAYPOINT_PATH_LIST = ' returning as waypointPathsList was runningWaypointPathList';
        return $this;
    }

    public function jinit_UnitWaypointStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_UnitWaypointStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\layer\unit\UnitWaypointStrings::jclinit();

