<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration;

class GameConfigurationUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $GAUGE_UPDATE = null;
    public $FROM = null;
    public $TO = null;
    public $COMPETITION_VALUE = 0;
    public static $jci_GameConfigurationUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameConfigurationUtil) {
            return;
        }
        self::$jci_GameConfigurationUtil = true;
        self::$instance = (new \org\allbinary\game\configuration\GameConfigurationUtil())->jinit_GameConfigurationUtil_0();
    }

    public function initFields_GameConfigurationUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->GAUGE_UPDATE = 'Gauge Update: ';
        $this->FROM = ' from: ';
        $this->TO = ' to: ';
        $this->COMPETITION_VALUE = 1;
        return $this;
    }

    public function jinit_GameConfigurationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_GameConfigurationUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function change_2($gameOptionsForm, $gauge) {
        $this->update_1($gauge);
        $gameConfigurationSingleton = \org\allbinary\game\configuration\GameConfigurationSingleton::getInstance_0();
        $gameConfiguration = $gameConfigurationSingleton->getInstanceByName_1($gauge->getLabel_0());
        $this->updateChallange_2($gameOptionsForm, $gameConfiguration);
    }
    public function update_1($gauge) {
        $gameConfigurationSingleton = \org\allbinary\game\configuration\GameConfigurationSingleton::getInstance_0();
        $gameConfiguration = $gameConfigurationSingleton->getInstanceByName_1($gauge->getLabel_0());
        $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
        $value = $smallIntegerSingletonFactory->getAt_1(\JR::arith('PLUS', $gauge->getValue_0(), \JV::intValue_0($gameConfiguration->getMinValue_0())));
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->GAUGE_UPDATE);
        $stringBuffer->append_1($gameConfiguration->getName_0());
        $stringBuffer->append_1($this->FROM);
        $stringBuffer->appendint_1(\JV::intValue_0($gameConfiguration->getValue_0()));
        $stringBuffer->append_1($this->TO);
        $stringBuffer->appendint_1(\JN::intValue_0($value));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->UPDATE);
        $gameConfiguration->setValue_1($value);
    }
    public function setDefault_1($gauge) {
        $gameConfigurationSingleton = \org\allbinary\game\configuration\GameConfigurationSingleton::getInstance_0();
        $gameConfiguration = $gameConfigurationSingleton->getInstanceByName_1($gauge->getLabel_0());
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Gauge Default: ');
        $stringBuffer->append_1($gameConfiguration->getName_0());
        $stringBuffer->append_1($this->TO);
        $stringBuffer->appendint_1(\JV::intValue_0($gameConfiguration->getDefaultValue_0()));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'setDefault');
        $gauge->setValue_1(\JR::i32(\JV::intValue_0($gameConfiguration->getDefaultValue_0()) - \JV::intValue_0($gameConfiguration->getMinValue_0())));
        $gameConfiguration->setValue_1($gameConfiguration->getDefaultValue_0());
    }
    public function updateChallange_2($gameOptionsForm, $gameConfiguration) {
        $gameConfigurationSingleton = \org\allbinary\game\configuration\GameConfigurationSingleton::getInstance_0();
        $gameConfigurationCentral = \org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0();
        if ((\JR::same($gameConfiguration, $gameConfigurationCentral->CHALLENGE_LEVEL))) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'updateChallange');
            $gameConfigurationCentral->COLLIDE_DAMAGE->setValue_1($gameConfiguration->getValue_0());
            $gameConfigurationCentral->ATTACK_CHALLENGE_LEVEL->setValue_1($gameConfiguration->getValue_0());
            $gameConfigurationCentral->DURABILITY_CHALLENGE_LEVEL->setValue_1($gameConfiguration->getValue_0());
            $gameConfigurationCentral->SPEED_CHALLENGE_LEVEL->setValue_1($gameConfiguration->getValue_0());
            $size = $gameOptionsForm->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $item = $gameOptionsForm->get_1($index);
                if (($item instanceof \org\allbinary\game\configuration\GameConfigurationGauge)) {
                    $gauge = $item;
                    $name = $item->getLabel_0();
                    $nextGameConfiguration = $gameConfigurationSingleton->getInstanceByName_1($name);
                    if ((\JR::same($nextGameConfiguration, $gameConfigurationCentral->COLLIDE_DAMAGE))) {
                        $gauge->setValue_1(\JR::i32(\JV::intValue_0($gameConfigurationCentral->COLLIDE_DAMAGE->getValue_0()) - \JV::intValue_0($gameConfiguration->getMinValue_0())));
                    } else if ((\JR::same($nextGameConfiguration, $gameConfigurationCentral->DURABILITY_CHALLENGE_LEVEL))) {
                        $gauge->setValue_1(\JR::i32(\JV::intValue_0($gameConfigurationCentral->DURABILITY_CHALLENGE_LEVEL->getValue_0()) - \JV::intValue_0($gameConfiguration->getMinValue_0())));
                    } else if ((\JR::same($nextGameConfiguration, $gameConfigurationCentral->ATTACK_CHALLENGE_LEVEL))) {
                        $gauge->setValue_1(\JR::i32(\JV::intValue_0($gameConfigurationCentral->ATTACK_CHALLENGE_LEVEL->getValue_0()) - \JV::intValue_0($gameConfiguration->getMinValue_0())));
                    } else if ((\JR::same($nextGameConfiguration, $gameConfigurationCentral->SPEED_CHALLENGE_LEVEL))) {
                        $gauge->setValue_1(\JR::i32(\JV::intValue_0($gameConfigurationCentral->SPEED_CHALLENGE_LEVEL->getValue_0()) - \JV::intValue_0($gameConfiguration->getMinValue_0())));
                    }
                }
            }
        }
    }
    public function updateCompetitionValue_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'updateCompetitionValue');
        $gameConfigurationCentral = \org\allbinary\game\configuration\GameConfigurationCentral::getInstance_0();
        $this->COMPETITION_VALUE = \JR::i32(\JR::i32(\JR::i32(\JV::intValue_0($gameConfigurationCentral->COLLIDE_DAMAGE->getValue_0()) + \JV::intValue_0($gameConfigurationCentral->ATTACK_CHALLENGE_LEVEL->getValue_0())) + \JV::intValue_0($gameConfigurationCentral->DURABILITY_CHALLENGE_LEVEL->getValue_0())) + \JV::intValue_0($gameConfigurationCentral->SPEED_CHALLENGE_LEVEL->getValue_0()));
        $this->COMPETITION_VALUE = (\JR::shr($this->COMPETITION_VALUE, 2));
    }
    public function getCompetitionValue_0() {
        return $this->COMPETITION_VALUE;
    }
}

\org\allbinary\game\configuration\GameConfigurationUtil::jclinit();

