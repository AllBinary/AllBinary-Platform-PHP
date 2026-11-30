<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class PrimaryWaypointHelper extends \java\lang\Object_ {
    public $waypointLayer = null;
    public static $jci_PrimaryWaypointHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PrimaryWaypointHelper) {
            return;
        }
        self::$jci_PrimaryWaypointHelper = true;
        self::$instance = (new \org\allbinary\game\input\form\PrimaryWaypointHelper())->jinit_PrimaryWaypointHelper_0();
    }

    public function initFields_PrimaryWaypointHelper() {
        $this->waypointLayer = \org\allbinary\game\layer\NullPathFindingLayer::$NULL_PATH_FINDING_LAYER;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_PrimaryWaypointHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_PrimaryWaypointHelper();
        return $this;
    }
    public function getWaypointLayer_0() {
        return $this->waypointLayer;
    }
    public function setWaypointLayer_1($waypointLayer) {
        $this->waypointLayer = $waypointLayer;
    }
}

\org\allbinary\game\input\form\PrimaryWaypointHelper::jclinit();

