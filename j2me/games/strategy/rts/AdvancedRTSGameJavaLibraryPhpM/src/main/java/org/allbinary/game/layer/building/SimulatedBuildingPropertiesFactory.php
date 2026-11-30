<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\building;

class SimulatedBuildingPropertiesFactory extends \org\allbinary\game\layer\building\BuildingPropertiesFactory {
    public static $jci_SimulatedBuildingPropertiesFactory = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_SimulatedBuildingPropertiesFactory) {
            return;
        }
        self::$jci_SimulatedBuildingPropertiesFactory = true;
        self::$instanceC = (new \org\allbinary\game\layer\building\SimulatedBuildingPropertiesFactory())->jinit_SimulatedBuildingPropertiesFactory_0();
    }

    public function initFields_SimulatedBuildingPropertiesFactory() {
        return $this;
    }

    public function jinit_SimulatedBuildingPropertiesFactory_0() {
        $this->jinit_BuildingPropertiesFactory_0();
        $this->initFields_SimulatedBuildingPropertiesFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function getEfficiencyPerLevel_1($buildingLayer) {
        return 0;
    }
    public function getDamageFloaters_1($buildingLayer) {
        $damageFloaters = \org\allbinary\game\combat\damage\DamageFloaters::getInstance_0();
        $this->damageFloatersPaintableInterface = $damageFloaters;
        return $damageFloaters;
    }
    public function getHealthBar_1($buildingLayer) {
        return \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
    }
    public function getHashtable_0() {
        return \org\allbinary\logic\StdUtil::getInstance_0()->NULL_TABLE;
    }
    public function getTrackingEvent_1($buildingLayer) {
        return (new \org\allbinary\game\tracking\TrackingEvent())->jinit_TrackingEvent_1(\org\allbinary\game\tracking\TrackingEventHandler::getInstance_0());
    }
}

\org\allbinary\game\layer\building\SimulatedBuildingPropertiesFactory::jclinit();

