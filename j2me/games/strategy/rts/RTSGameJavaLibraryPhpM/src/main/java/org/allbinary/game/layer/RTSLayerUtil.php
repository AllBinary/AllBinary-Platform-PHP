<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class RTSLayerUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $groupCommonFactory = null;
    public $MAX_RELOAD_TIME = 0;
    public static $jci_RTSLayerUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RTSLayerUtil) {
            return;
        }
        self::$jci_RTSLayerUtil = true;
        self::$instance = (new \org\allbinary\game\layer\RTSLayerUtil())->jinit_RTSLayerUtil_0();
    }

    public function initFields_RTSLayerUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->groupCommonFactory = \org\allbinary\game\identification\GroupCommonFactory::getInstance_0();
        $this->MAX_RELOAD_TIME = \JR::ldiv(\java\lang\Integer::$MAX_VALUE, 100000);
        return $this;
    }

    public function jinit_RTSLayerUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_RTSLayerUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function createWeaponProperties_3($weaponProperties, $currentLevel, $lastLevel) {
        $reloadTime = $weaponProperties->getReloadTime_0();
        if (($lastLevel > $currentLevel)) {
            $reloadTime = \JR::ladd($reloadTime, 50);
        } else if (($lastLevel < $currentLevel)) {
            $reloadTime = \JR::lsub($reloadTime, 50);
        }
        $newWeaponProperties = (new \org\allbinary\game\combat\weapon\WeaponProperties())->jinit_WeaponProperties_5($reloadTime, $weaponProperties->getTargetingTime_0(), $weaponProperties->getSpeed_0()->getUnscaled_0(), \JR::i32(\JR::idiv($weaponProperties->getDamage_0(), $lastLevel) * $currentLevel), $weaponProperties->getDissipation_0());
        return $newWeaponProperties;
    }
    public function downgrade_1($rtsLayer) {
        $rtsLayer->setLevel_1(\JR::i32($rtsLayer->getLevel_0() - 1));
        $partInterfaceArray = $rtsLayer->getPartInterfaceArray_0();
        $size = \count($partInterfaceArray);
        $partInterface = null;
        $index = $size;
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $partInterface = $partInterfaceArray[$index];
            $partInterface->setWeaponProperties_1($this->createWeaponProperties_3($partInterface->getWeaponProperties_0(), $rtsLayer->getLevel_0(), \JR::i32($rtsLayer->getLevel_0() + 1)));
        }
        $rtsLayer->select_0();
    }
    public function upgrade_1($rtsLayer) {
        $rtsLayer->setLevel_1(\JR::i32($rtsLayer->getLevel_0() + 1));
        $partInterfaceArray = $rtsLayer->getPartInterfaceArray_0();
        $size = \count($partInterfaceArray);
        $partInterface = null;
        $index = $size;
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $partInterface = $partInterfaceArray[$index];
            $partInterface->setWeaponProperties_1($this->createWeaponProperties_3($partInterface->getWeaponProperties_0(), $rtsLayer->getLevel_0(), \JR::i32($rtsLayer->getLevel_0() - 1)));
        }
        $rtsLayer->select_0();
    }
    public function getCostExponential_1($cost) {
        return (\JR::ldiv((\JR::lmul(\JR::lmul($cost, $cost), $cost)), (\JR::lmul($cost, 1000))));
    }
    public function getWeaponPropertiesCost_1($weaponProperties) {
        $cost = (\JR::ladd(\JR::i32($weaponProperties->getDamage_0() + $weaponProperties->getRange_0()), (\JR::lshr((\JR::ldiv($this->MAX_RELOAD_TIME, $weaponProperties->getReloadTime_0())), 1))));
        $cost = $this->getCostExponential_1($cost);
        return \JR::i32($cost);
    }
    public function getCost_1($rtsLayer) {
        $total = 0;
        $partInterfaceArray = $rtsLayer->getPartInterfaceArray_0();
        $size = \count($partInterfaceArray);
        $partInterface = null;
        $weaponProperties = null;
        $index = \JR::i32($size - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $partInterface = $partInterfaceArray[$index];
            $weaponProperties = $partInterface->getWeaponProperties_0();
            $total = \JR::i32($total + $this->getWeaponPropertiesCost_1($weaponProperties));
        }
        return $total;
    }
    public function getDowngradeCost_1($rtsLayer) {
        $partInterfaceArray = $rtsLayer->getPartInterfaceArray_0();
        $size = \count($partInterfaceArray);
        $downgradeCost = 0;
        $partInterface = null;
        $weaponProperties = null;
        $downgradeWeaponCost = 0;
        $currentWeaponCost = 0;
        $index = \JR::i32($size - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $partInterface = $partInterfaceArray[$index];
            $weaponProperties = $partInterface->getWeaponProperties_0();
            $downgradeWeaponCost = $this->getWeaponPropertiesCost_1($this->createWeaponProperties_3($weaponProperties, \JR::i32($rtsLayer->getLevel_0() - 1), $rtsLayer->getLevel_0()));
            $currentWeaponCost = $this->getWeaponPropertiesCost_1($weaponProperties);
            $downgradeCost = \JR::i32($downgradeCost + (\JR::i32($currentWeaponCost - $downgradeWeaponCost)));
        }
        $downgradeCost = \JR::idiv(\JR::i32($downgradeCost * 9), 10);
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Total Cost: ')->appendint_1($downgradeCost)->toString_0(), $this, 'getDowngradeCost');
        return $downgradeCost;
    }
    public function getUpgradeCost_1($rtsLayer) {
        $upgradeCost = 0;
        $partInterfaceArray = $rtsLayer->getPartInterfaceArray_0();
        $size = \count($partInterfaceArray);
        $partInterface = null;
        $weaponProperties = null;
        $upgradedWeaponCost = 0;
        $currentWeaponCost = 0;
        $index = \JR::i32($size - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $partInterface = $partInterfaceArray[$index];
            $weaponProperties = $partInterface->getWeaponProperties_0();
            $upgradedWeaponCost = $this->getWeaponPropertiesCost_1($this->createWeaponProperties_3($weaponProperties, \JR::i32($rtsLayer->getLevel_0() + 1), $rtsLayer->getLevel_0()));
            $currentWeaponCost = $this->getWeaponPropertiesCost_1($weaponProperties);
            $upgradeCost = \JR::i32($upgradeCost + (\JR::i32($upgradedWeaponCost - $currentWeaponCost)));
        }
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Total Cost: ')->appendint_1($upgradeCost)->toString_0(), $this, 'getUpgradeCost');
        return $upgradeCost;
    }
    public function destroyAndClear_1($list) {
        $rtsLayer = null;
        $index = \JR::i32($list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $rtsLayer = $list->get_1($index);
            $rtsLayer->setDestroyed_1(true);
        }
        $list->clear_0();
    }
    public function createFakeRTSLayerHashtable_1($baseRaceTrackGeographicMap) {
        $hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        $layerManager = (new \org\allbinary\game\layer\FakeLayerManager())->jinit_FakeLayerManager_1(\org\allbinary\game\GameInfo::$NONE);
        $layerManager->setGeographicMapInterface_1(\JR::arr([$baseRaceTrackGeographicMap]));
        $hashtable->put_2(\org\allbinary\game\layer\AllBinaryGameLayerManager::$ID, $layerManager);
        $hashtable->put_2(\org\allbinary\direction\DirectionFactory::getInstance_0()->NAME, \org\allbinary\direction\DirectionFactory::getInstance_0()->LEFT);
        $hashtable->put_2($this->groupCommonFactory->ID, \org\allbinary\game\identification\BasicGroupFactory::getInstance_0()->NONE_ARRAY);
        return $hashtable;
    }
}

\org\allbinary\game\layer\RTSLayerUtil::jclinit();

