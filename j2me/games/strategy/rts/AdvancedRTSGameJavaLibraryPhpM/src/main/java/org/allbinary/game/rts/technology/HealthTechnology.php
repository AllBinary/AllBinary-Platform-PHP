<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\rts\technology;

class HealthTechnology extends \java\lang\Object_ implements \org\allbinary\game\layer\RTSInterface {
    public $level = 0;
    public $maxLevel = 0;
    public static $jci_HealthTechnology = false;

    public static function jclinit() {
        if (self::$jci_HealthTechnology) {
            return;
        }
        self::$jci_HealthTechnology = true;
    }

    public function initFields_HealthTechnology() {
        return $this;
    }
    public function jinit_HealthTechnology_1($maxLevel) {
        $this->jinit_Object_0();
        $this->initFields_HealthTechnology();
        $this->maxLevel = $maxLevel;
        return $this;
    }
    public function isCompleted_0() {
        return false;
    }
    public function getPercentComplete_0() {
        return 0;
    }
    public function getLevel_0() {
        return $this->level;
    }
    public function getMaxLevel_0() {
        return $this->maxLevel;
    }
    public function getCost_0() {
        return 0;
    }
    public function downgrade_0() {
    }
    public function getDowngradeCost_0() {
        return 0;
    }
    public function isDowngradeable_0() {
        return false;
    }
    public function getUpgradeCost_0() {
        return \JR::i32((\JR::i32($this->getLevel_0() * $this->getLevel_0())) * 1000);
    }
    public function isUpgradeable_0() {
        if (($this->getLevel_0() < $this->getMaxLevel_0())) {
            return true;
        } else {
            return false;
        }
    }
    public function upgrade_0() {
        $this->level = \JR::i32($this->level + 1);
        $unitTechnologySingletonFactory = \org\allbinary\game\rts\technology\UnitTechnologySingletonFactory::getInstance_0();
        $unitTechnologySingletonFactory->setHealth_1(\JR::i32($unitTechnologySingletonFactory->getHealth_0() + (\JR::i32($this->getLevel_0() * 100))));
    }
    public function isSelfUpgradeable_0() {
        return false;
    }
}

\org\allbinary\game\rts\technology\HealthTechnology::jclinit();

