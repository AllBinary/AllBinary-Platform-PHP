<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\building;

class BuildingPropertiesFactory extends \java\lang\Object_ {
    public $damageFloatersPaintableInterface = null;
    public static $jci_BuildingPropertiesFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BuildingPropertiesFactory) {
            return;
        }
        self::$jci_BuildingPropertiesFactory = true;
        self::$instance = (new \org\allbinary\game\layer\building\BuildingPropertiesFactory())->jinit_BuildingPropertiesFactory_0();
    }

    public function initFields_BuildingPropertiesFactory() {
        $this->damageFloatersPaintableInterface = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
        return $this;
    }

    public function jinit_BuildingPropertiesFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BuildingPropertiesFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getEfficiencyPerLevel_1($buildingLayer) {
        return \JR::i32(\JR::idiv(10000, $buildingLayer->getMaxLevel_0()) + \JR::irem(10000, $buildingLayer->getMaxLevel_0()));
    }
    public function getDamageFloaters_1($buildingLayer) {
        $damageFloaters = \org\allbinary\game\combat\damage\DamageFloaters::getInstance_0();
        if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\GameFeatureFactory::getInstance_0()->DAMAGE_FLOATERS)) {
            $damageFloaters = (new \org\allbinary\game\combat\damage\PtsDamageFloaters())->jinit_PtsDamageFloaters_1($buildingLayer);
            $this->damageFloatersPaintableInterface = $damageFloaters;
        } else {
            $damageFloaters = (new \org\allbinary\game\combat\damage\DamageFloaters())->jinit_DamageFloaters_0();
        }
        return $damageFloaters;
    }
    public function getHealthBar_1($buildingLayer) {
        $healthBar = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
        if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\GameFeatureFactory::getInstance_0()->HEALTH_BARS)) {
            $healthBar = (new \org\allbinary\game\health\HealthBar())->jinit_HealthBar_4($buildingLayer, $buildingLayer->getHealthInterface_0(), (new \org\allbinary\game\health\HealthBarTwodAnimation())->jinit_HealthBarTwodAnimation_2($buildingLayer, \org\allbinary\game\graphics\hud\BasicHudFactory::getInstance_0()->BOTTOMLEFT), -1);
        }
        return $healthBar;
    }
    public function getHashtable_0() {
        return \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
    }
    public function getTrackingEvent_1($buildingLayer) {
        return (new \org\allbinary\game\tracking\TrackingEvent())->jinit_TrackingEvent_1($buildingLayer);
    }
}

\org\allbinary\game\layer\building\BuildingPropertiesFactory::jclinit();

