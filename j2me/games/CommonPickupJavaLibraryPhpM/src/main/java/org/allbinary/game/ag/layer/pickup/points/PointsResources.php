<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\pickup\points;

class PointsResources extends \java\lang\Object_ {
    public $RESOURCE = null;
    public $RESOURCE_2 = null;
    public $RESOURCE_3 = null;
    public $RESOURCE_4 = null;
    public static $jci_PointsResources = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_PointsResources) {
            return;
        }
        self::$jci_PointsResources = true;
        self::$SINGLETON = (new \org\allbinary\game\ag\layer\pickup\points\PointsResources())->jinit_PointsResources_0();
    }

    public function initFields_PointsResources() {
        $this->RESOURCE = 'points_drop_20_by_20.png';
        $this->RESOURCE_2 = 'points_2_drop_20_by_20.png';
        $this->RESOURCE_3 = 'points_3_drop_20_by_20.png';
        $this->RESOURCE_4 = 'points_4_drop_20_by_20.png';
        return $this;
    }
    public function jinit_PointsResources_0() {
        $this->jinit_Object_0();
        $this->initFields_PointsResources();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\game\ag\layer\pickup\points\PointsResources::jclinit();

