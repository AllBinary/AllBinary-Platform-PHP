<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration;

class GameConfigurationCentral extends \java\lang\Object_ {
    public $logUtil = null;
    public $SCALE = null;
    public $ORIENTATION = null;
    public $SENSOR_UPDATE_RATE = null;
    public $VIBRATION = null;
    public $CHALLENGE_LEVEL = null;
    public $COLLIDE_DAMAGE = null;
    public $DURABILITY_CHALLENGE_LEVEL = null;
    public $SPEED_CHALLENGE_LEVEL = null;
    public $ATTACK_CHALLENGE_LEVEL = null;
    public $CONTROL_LEVEL = null;
    public $PLAYER_INPUT_WAIT = null;
    public $SPEED = null;
    public $SOUND_VOLUME = null;
    public $MAX_GAME_OBJECTS = null;
    public $MAX_LAYERS = null;
    public $gameControlFidelity = 0;
    public static $jci_GameConfigurationCentral = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_GameConfigurationCentral) {
            return;
        }
        self::$jci_GameConfigurationCentral = true;
        self::$SINGLETON = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_GameConfigurationCentral() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->gameControlFidelity = 36;
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$SINGLETON, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$SINGLETON = (new \org\allbinary\game\configuration\GameConfigurationCentral())->jinit_GameConfigurationCentral_0();
        }
        return self::$SINGLETON;
    }
    public function jinit_GameConfigurationCentral_0() {
        $this->jinit_Object_0();
        $this->initFields_GameConfigurationCentral();
        $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
        $this->SCALE = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Scale', $smallIntegerSingletonFactory->getAt_1(2), $smallIntegerSingletonFactory->getAt_1(2), $smallIntegerSingletonFactory->getAt_1(3));
        $this->ORIENTATION = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Orientation', $smallIntegerSingletonFactory->getAt_1(0), $smallIntegerSingletonFactory->getAt_1(0), $smallIntegerSingletonFactory->getAt_1(8));
        $this->SENSOR_UPDATE_RATE = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Sensor Update Rate', $smallIntegerSingletonFactory->getAt_1(0), $smallIntegerSingletonFactory->getAt_1(0), $smallIntegerSingletonFactory->getAt_1(3));
        $this->VIBRATION = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Vibration', $smallIntegerSingletonFactory->getAt_1(0), $smallIntegerSingletonFactory->getAt_1(0), $smallIntegerSingletonFactory->getAt_1(3));
        $this->CHALLENGE_LEVEL = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Global Challenge Level', $smallIntegerSingletonFactory->getAt_1(3), $smallIntegerSingletonFactory->getAt_1(1), $smallIntegerSingletonFactory->getAt_1(10));
        $this->COLLIDE_DAMAGE = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Collide Damage Challenge Level', $smallIntegerSingletonFactory->getAt_1(3), $smallIntegerSingletonFactory->getAt_1(1), $smallIntegerSingletonFactory->getAt_1(10));
        $this->DURABILITY_CHALLENGE_LEVEL = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Enemy Durability Challenge Level', $smallIntegerSingletonFactory->getAt_1(3), $smallIntegerSingletonFactory->getAt_1(1), $smallIntegerSingletonFactory->getAt_1(10));
        $this->SPEED_CHALLENGE_LEVEL = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Enemy Speed Challenge Level', $smallIntegerSingletonFactory->getAt_1(3), $smallIntegerSingletonFactory->getAt_1(1), $smallIntegerSingletonFactory->getAt_1(10));
        $this->ATTACK_CHALLENGE_LEVEL = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Enemy Attack Challenge Level', $smallIntegerSingletonFactory->getAt_1(3), $smallIntegerSingletonFactory->getAt_1(1), $smallIntegerSingletonFactory->getAt_1(10));
        $this->CONTROL_LEVEL = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Control Fidelity', $smallIntegerSingletonFactory->getAt_1(5), $smallIntegerSingletonFactory->getAt_1(1), $smallIntegerSingletonFactory->getAt_1(10));
        $this->PLAYER_INPUT_WAIT = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Input Wait', $smallIntegerSingletonFactory->getAt_1(5), $smallIntegerSingletonFactory->getAt_1(1), $smallIntegerSingletonFactory->getAt_1(10));
        $this->SPEED = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Game Speed (Device Specific)', $smallIntegerSingletonFactory->getAt_1(5), $smallIntegerSingletonFactory->getAt_1(1), $smallIntegerSingletonFactory->getAt_1(10));
        $this->SOUND_VOLUME = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Sound Volume', $smallIntegerSingletonFactory->getAt_1(6), $smallIntegerSingletonFactory->getAt_1(0), $smallIntegerSingletonFactory->getAt_1(10));
        $this->MAX_GAME_OBJECTS = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Max Game Objects', $smallIntegerSingletonFactory->getAt_1(20), $smallIntegerSingletonFactory->getAt_1(1), $smallIntegerSingletonFactory->getAt_1(50));
        $this->MAX_LAYERS = (new \org\allbinary\game\configuration\GameConfiguration())->jinit_GameConfiguration_4('Max Layers', $smallIntegerSingletonFactory->getAt_1(20), $smallIntegerSingletonFactory->getAt_1(1), $smallIntegerSingletonFactory->getAt_1(50));
        return $this;
    }
    public function load_1($abeClientInformation) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        try {
            $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
            $keyValuePersistance = \org\allbinary\game\configuration\persistance\GameConfigurationPersistanceSingleton::getInstance_0();
            $keyValuePersistance->clear_0();
            $keyValuePersistance->loadAll_1($abeClientInformation);
            $list = $keyValuePersistance->getIds_0();
            if (($list->size_0() > 0)) {
                $hashtable = $keyValuePersistance->get_1(0);
                $anyType = $this->SCALE->getName_0();
                $value = $hashtable->get_1($anyType);
                $this->SCALE->setValue_1($smallIntegerSingletonFactory->getAt_1(\JV::intValue_0(\java\lang\Integer::valueOf_1($value))));
            } else {
                $this->logUtil->putF_3('No Game Configuration To Load', $this, $commonStrings->LOAD);
            }
        } catch (\Throwable $jxN72311) {
            $jcN72311 = \JR::caught($jxN72311);
            if (($jcN72311 instanceof \java\lang\Exception)) {
                $e = $jcN72311;
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->LOAD, $e);
            } else {
                throw $jxN72311;
            }
        }
    }
    public function setGameControlFidelity_1($gameControlFidelity) {
        $this->gameControlFidelity = $gameControlFidelity;
    }
    public function getGameControlFidelity_0() {
        return $this->gameControlFidelity;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $commonStrings = \org\allbinary\string\CommonSeps::getInstance_0();
        $stringBuffer->append_1($commonStrings->COMMA_SEP);
        $stringBuffer->append_1($this->SCALE->getName_0());
        $stringBuffer->append_1($commonStrings->EQUALS);
        $stringBuffer->appendint_1(\JV::intValue_0($this->SCALE->getValue_0()));
        $stringBuffer->append_1($commonStrings->COMMA_SEP);
        $stringBuffer->append_1($this->ORIENTATION->getName_0());
        $stringBuffer->append_1($commonStrings->EQUALS);
        $stringBuffer->appendint_1(\JV::intValue_0($this->ORIENTATION->getValue_0()));
        $stringBuffer->append_1($commonStrings->COMMA_SEP);
        $stringBuffer->append_1($this->SENSOR_UPDATE_RATE->getName_0());
        $stringBuffer->append_1($commonStrings->EQUALS);
        $stringBuffer->appendint_1(\JV::intValue_0($this->SENSOR_UPDATE_RATE->getValue_0()));
        $stringBuffer->append_1($commonStrings->COMMA_SEP);
        $stringBuffer->append_1($this->VIBRATION->getName_0());
        $stringBuffer->append_1($commonStrings->EQUALS);
        $stringBuffer->appendint_1(\JV::intValue_0($this->VIBRATION->getValue_0()));
        $stringBuffer->append_1($commonStrings->COMMA_SEP);
        $stringBuffer->append_1($this->CHALLENGE_LEVEL->getName_0());
        $stringBuffer->append_1($commonStrings->EQUALS);
        $stringBuffer->appendint_1(\JV::intValue_0($this->CHALLENGE_LEVEL->getValue_0()));
        $stringBuffer->append_1($commonStrings->COMMA_SEP);
        $stringBuffer->append_1($this->COLLIDE_DAMAGE->getName_0());
        $stringBuffer->append_1($commonStrings->EQUALS);
        $stringBuffer->appendint_1(\JV::intValue_0($this->COLLIDE_DAMAGE->getValue_0()));
        $stringBuffer->append_1($commonStrings->COMMA_SEP);
        $stringBuffer->append_1($this->DURABILITY_CHALLENGE_LEVEL->getName_0());
        $stringBuffer->append_1($commonStrings->EQUALS);
        $stringBuffer->appendint_1(\JV::intValue_0($this->DURABILITY_CHALLENGE_LEVEL->getValue_0()));
        $stringBuffer->append_1($commonStrings->COMMA_SEP);
        $stringBuffer->append_1($this->SPEED_CHALLENGE_LEVEL->getName_0());
        $stringBuffer->append_1($commonStrings->EQUALS);
        $stringBuffer->appendint_1(\JV::intValue_0($this->SPEED_CHALLENGE_LEVEL->getValue_0()));
        $stringBuffer->append_1($commonStrings->COMMA_SEP);
        $stringBuffer->append_1($this->ATTACK_CHALLENGE_LEVEL->getName_0());
        $stringBuffer->append_1($commonStrings->EQUALS);
        $stringBuffer->appendint_1(\JV::intValue_0($this->ATTACK_CHALLENGE_LEVEL->getValue_0()));
        $stringBuffer->append_1($commonStrings->COMMA_SEP);
        $stringBuffer->append_1($this->CONTROL_LEVEL->getName_0());
        $stringBuffer->append_1($commonStrings->EQUALS);
        $stringBuffer->appendint_1(\JV::intValue_0($this->CONTROL_LEVEL->getValue_0()));
        $stringBuffer->append_1($commonStrings->COMMA_SEP);
        $stringBuffer->append_1($this->SPEED->getName_0());
        $stringBuffer->append_1($commonStrings->EQUALS);
        $stringBuffer->appendint_1(\JV::intValue_0($this->SPEED->getValue_0()));
        $stringBuffer->append_1($commonStrings->COMMA_SEP);
        $stringBuffer->append_1($this->MAX_GAME_OBJECTS->getName_0());
        $stringBuffer->append_1($commonStrings->EQUALS);
        $stringBuffer->appendint_1(\JV::intValue_0($this->MAX_GAME_OBJECTS->getValue_0()));
        $stringBuffer->append_1($commonStrings->COMMA_SEP);
        $stringBuffer->append_1($this->MAX_LAYERS->getName_0());
        $stringBuffer->append_1($commonStrings->EQUALS);
        $stringBuffer->appendint_1(\JV::intValue_0($this->MAX_LAYERS->getValue_0()));
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\configuration\GameConfigurationCentral::jclinit();

