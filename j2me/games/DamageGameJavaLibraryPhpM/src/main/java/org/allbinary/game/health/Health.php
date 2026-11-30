<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\health;

class Health extends \java\lang\Object_ implements \org\allbinary\game\health\HealthInterface {
    public $health = 0;
    public $maxHealth = 0;
    public $healthListenerInterface = null;
    public static $jci_Health = false;
    public static $NULL_HEALTH = null;
    public static $NAME = 'Health Resource';
    public static $HEALTH_LABEL = 'Health: ';
    public static $MAX_HEALTH_LABEL = ' Max: ';

    public static function jclinit() {
        if (self::$jci_Health) {
            return;
        }
        self::$jci_Health = true;
        self::$NULL_HEALTH = (new \org\allbinary\game\health\Health())->jinit_Health_1(0);
    }

    public function initFields_Health() {
        $this->healthListenerInterface = \org\allbinary\game\health\NullHealthListener::$NULL_HEALTH_LISTENER;
        return $this;
    }
    public function jinit_Health_1($maxHealth) {
        $this->jinit_Object_0();
        $this->initFields_Health();
        $this->setMaxHealth_1($maxHealth);
        $this->setHealth_1($maxHealth);
        return $this;
    }
    public function heal_1($ahealth) {
        $newHealth = \JR::i32($this->getHealth_0() + $ahealth);
        if (($newHealth > $this->getMaxHealth_0())) {
            $this->setHealth_1($this->getMaxHealth_0());
        } else {
            $this->setHealth_1($newHealth);
        }
    }
    public function healMax_0() {
        $this->setHealth_1($this->getMaxHealth_0());
    }
    public function isDamaged_0() {
        if (($this->getHealth_0() != $this->getMaxHealth_0())) {
            return true;
        } else {
            return false;
        }
    }
    public function damage_1($ahealth) {
        if (($ahealth < 0)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('******* Trying to heal when damaging. Damage: ');
            $stringBuffer->appendint_1($ahealth);
            $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
            $stringBuffer->append_1($this->toString_0());
            \org\allbinary\logic\communication\log\ForcedLogUtil::log_2($stringBuffer->toString_0(), $this);
            return;
        }
        $health = \JR::i32($this->getHealth_0() - $ahealth);
        $this->setHealth_1($health);
    }
    public function isAlive_0() {
        if (($this->getHealth_0() <= 0)) {
            return false;
        } else {
            return true;
        }
    }
    public function getMaxHealth_0() {
        return $this->maxHealth;
    }
    public function setMaxHealth_1($maxHealth) {
        $this->maxHealth = $maxHealth;
    }
    public function setHealth_1($health) {
        if (($health > $this->getMaxHealth_0())) {
            $this->health = $this->getMaxHealth_0();
        } else if (($health < 0)) {
            $this->health = 0;
        } else {
            $this->health = $health;
        }
        if (($this->healthListenerInterface !== null)) {
            $this->healthListenerInterface->onHealthChange_0();
        }
    }
    public function getHealth_0() {
        return $this->health;
    }
    public function addListener_1($healthGraphic) {
        $this->healthListenerInterface = $healthGraphic;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(self::$HEALTH_LABEL);
        $stringBuffer->appendint_1($this->health);
        $stringBuffer->append_1(self::$MAX_HEALTH_LABEL);
        $stringBuffer->appendint_1($this->maxHealth);
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\health\Health::jclinit();

