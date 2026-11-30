<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\combat\weapon;

class WeaponProperties extends \org\allbinary\game\combat\weapon\SimpleWeaponProperties {
    public $reloadTime = 0;
    public $targetingTime = 0;
    public $speed = null;
    public $MAX = 0;
    public $ZERO = 0;
    public static $jci_WeaponProperties = false;
    public static $NULL_WEAPON_PROPERTIES = null;
    public static $messageSent = false;
    public static $DAMAGE = 'Damage: ';
    public static $RANGE = 'Range: ';
    public static $RELOAD = 'Reload: ';

    public static function jclinit() {
        if (self::$jci_WeaponProperties) {
            return;
        }
        self::$jci_WeaponProperties = true;
        self::$NULL_WEAPON_PROPERTIES = (new \org\allbinary\game\combat\weapon\WeaponProperties())->jinit_WeaponProperties_5(0, 0, 0, 0, \JR::i16(0));
    }

    public function initFields_WeaponProperties() {
        $this->speed = \org\allbinary\logic\math\BasicDecimal::$ZERO_BIGDECIMAL;
        $this->MAX = 10240;
        $this->ZERO = 0;
        return $this;
    }
    public function jinit_WeaponProperties_5($reloadTime, $targetingTime, $speed, $damage, $dissipation) {
        $this->jinit_SimpleWeaponProperties_0();
        $this->initFields_WeaponProperties();
        if (((($speed < $this->MAX) && ($speed != 0)) && (!self::$messageSent))) {
            $MESSAGE = 'Danger Danger Danger: Speed probably to slow if using 1 degree calculations as velocity for a single axis could be below 1024: ';
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($MESSAGE)->appendlong_1($speed)->toString_0(), $this, $commonStrings->CONSTRUCTOR);
            self::$messageSent = true;
        }
        $this->setReloadTime_1($reloadTime);
        $this->setTargetingTime_1($targetingTime);
        $this->setDamage_1($damage);
        $this->setDissipation_1($dissipation);
        $this->setSpeed_1((new \org\allbinary\logic\math\BasicDecimal())->jinit_BasicDecimal_1($speed));
        if (($dissipation != $this->ZERO)) {
            $unscaledDamage = \JR::lmul($this->speed->getUnscaled_0(), $damage);
            $scaledDissipation = \JR::i32($dissipation * $this->speed->getScaledFactorValue_0());
            $value = (\JR::ldiv($unscaledDamage, $scaledDissipation));
            $this->setRange_1(\JR::idiv(\JR::i32((\JR::lmul($value, 9))), 10));
        }
        return $this;
    }
    public function setReloadTime_1($reloadTime) {
        $this->reloadTime = $reloadTime;
    }
    public function getReloadTime_0() {
        return $this->reloadTime;
    }
    public function setTargetingTime_1($targetingTime) {
        $this->targetingTime = $targetingTime;
    }
    public function getTargetingTime_0() {
        return $this->targetingTime;
    }
    public function getSpeed_0() {
        return $this->speed;
    }
    public function setSpeed_1($speed) {
        $this->speed = $speed;
    }
    public function getDamageI_1($range) {
        return \JR::i32($this->getDamage_0() - (\JR::idiv((\JR::i32($this->getDissipation_0() * $range)), $this->speed->getScaled_0())));
    }
    public function toStringArray_0() {
        $index = 0;
        $stringArray = \JR::newArray(3, null);
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringArray[\JR::postInc($index, +1, 'INT')] = $stringBuffer->append_1(self::$DAMAGE)->appendint_1($this->getDamage_0())->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringArray[\JR::postInc($index, +1, 'INT')] = $stringBuffer->append_1(self::$RANGE)->appendint_1($this->getRange_0())->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringArray[\JR::postInc($index, +1, 'INT')] = $stringBuffer->append_1(self::$RELOAD)->appendlong_1($this->getReloadTime_0())->toString_0();
        return $stringArray;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(self::$DAMAGE)->appendint_1($this->getDamage_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $stringBuffer->append_1(self::$RANGE)->appendint_1($this->getRange_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $stringBuffer->append_1(self::$RELOAD)->appendlong_1($this->getReloadTime_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\combat\weapon\WeaponProperties::jclinit();

