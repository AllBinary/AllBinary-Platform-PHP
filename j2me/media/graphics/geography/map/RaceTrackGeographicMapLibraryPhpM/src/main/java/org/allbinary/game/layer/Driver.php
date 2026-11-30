<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class Driver extends \java\lang\Object_ {
    public $turnSpeed = null;
    public $trackPathSelectionSkill = null;
    public $aggression = null;
    public static $jci_Driver = false;
    public static $NULL_DRIVER = null;

    public static function jclinit() {
        if (self::$jci_Driver) {
            return;
        }
        self::$jci_Driver = true;
        self::$NULL_DRIVER = (new \org\allbinary\game\layer\Driver())->jinit_Driver_3(\org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(0), \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(0), (new \org\allbinary\game\layer\Aggression())->jinit_Aggression_3(\org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(0), \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(0), \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(0)));
    }

    public function initFields_Driver() {
        $this->turnSpeed = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(0);
        $this->trackPathSelectionSkill = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(0);
        return $this;
    }
    public function jinit_Driver_3($turnSpeed, $trackPathSelectionSkill, $aggression) {
        $this->jinit_Object_0();
        $this->initFields_Driver();
        $this->setTurnSpeed_1($turnSpeed);
        $this->setTrackPathSelectionSkill_1($trackPathSelectionSkill);
        $this->aggression = $aggression;
        return $this;
    }
    public function getTurnSpeed_0() {
        return $this->turnSpeed;
    }
    public function setTurnSpeed_1($turnSpeed) {
        $this->turnSpeed = $turnSpeed;
    }
    public function getTrackPathSelectionSkill_0() {
        return $this->trackPathSelectionSkill;
    }
    public function setTrackPathSelectionSkill_1($trackPathSelectionSkill) {
        $this->trackPathSelectionSkill = $trackPathSelectionSkill;
    }
    public function getAggression_0() {
        return $this->aggression;
    }
    public function setAggression_1($aggression) {
        $this->aggression = $aggression;
    }
}

\org\allbinary\game\layer\Driver::jclinit();

