<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\rts\technology;

class UnitTechnologySingletonFactory extends \java\lang\Object_ {
    public $damage = 0;
    public $health = 0;
    public $reload = 0;
    public $repair = 0;
    public $speed = 0;
    public static $jci_UnitTechnologySingletonFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_UnitTechnologySingletonFactory) {
            return;
        }
        self::$jci_UnitTechnologySingletonFactory = true;
        self::$instance = (new \org\allbinary\game\rts\technology\UnitTechnologySingletonFactory())->jinit_UnitTechnologySingletonFactory_0();
    }

    public function initFields_UnitTechnologySingletonFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_UnitTechnologySingletonFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_UnitTechnologySingletonFactory();
        return $this;
    }
    public function init_0() {
        $this->setDamage_1(0);
        $this->setHealth_1(0);
        $this->setReload_1(0);
        $this->setRepair_1(0);
        $this->setSpeed_1(0);
    }
    public function getDamage_0() {
        return $this->damage;
    }
    public function setDamage_1($damage) {
        $this->damage = $damage;
    }
    public function getHealth_0() {
        return $this->health;
    }
    public function setHealth_1($health) {
        $this->health = $health;
    }
    public function getReload_0() {
        return $this->reload;
    }
    public function setReload_1($reload) {
        $this->reload = $reload;
    }
    public function getRepair_0() {
        return $this->repair;
    }
    public function setRepair_1($repair) {
        $this->repair = $repair;
    }
    public function getSpeed_0() {
        return $this->speed;
    }
    public function setSpeed_1($speed) {
        $this->speed = $speed;
    }
}

\org\allbinary\game\rts\technology\UnitTechnologySingletonFactory::jclinit();

