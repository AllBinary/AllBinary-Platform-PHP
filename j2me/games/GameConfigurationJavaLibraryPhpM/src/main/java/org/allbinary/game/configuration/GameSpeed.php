<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration;

class GameSpeed extends \java\lang\Object_ {
    public static $jci_GameSpeed = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameSpeed) {
            return;
        }
        self::$jci_GameSpeed = true;
        self::$instance = (new \org\allbinary\game\configuration\GameSpeed())->jinit_GameSpeed_0();
    }

    public function initFields_GameSpeed() {
        return $this;
    }

    public function jinit_GameSpeed_0() {
        $this->jinit_Object_0();
        $this->initFields_GameSpeed();
        return $this;
    }
    public function getSpeed_0() {
        $speedGameConfiguration = \org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0()->SPEED;
        return (\JR::i32(\JR::i32(\JV::intValue_0($speedGameConfiguration->getMaxValue_0()) - \JV::intValue_0($speedGameConfiguration->getValue_0())) + 1));
    }
    public function getDelay_0() {
        $speedGameConfiguration = \org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0()->SPEED;
        return \JR::i32(19 * (\JR::i32(\JV::intValue_0($speedGameConfiguration->getMaxValue_0()) - \JV::intValue_0($speedGameConfiguration->getValue_0()))));
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\configuration\GameSpeed::jclinit();

