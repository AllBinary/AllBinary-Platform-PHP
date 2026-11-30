<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\game\skill;

class GameSkill extends \java\lang\Object_ {
    public $gameSkillType = null;
    public $extra = null;
    public $time = 0;
    public $vector = null;
    public $GAME_SKILL_LABEL = null;
    public $EXTRA_LABEL = null;
    public $TIME_LABEL = null;
    public static $jci_GameSkill = false;
    public static $hashMap = null;

    public static function jclinit() {
        if (self::$jci_GameSkill) {
            return;
        }
        self::$jci_GameSkill = true;
        self::$hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
    }

    public function initFields_GameSkill() {
        $this->GAME_SKILL_LABEL = 'GameSkill: ';
        $this->EXTRA_LABEL = 'Extra: ';
        $this->TIME_LABEL = 'Time: ';
        return $this;
    }
    public function jinit_GameSkill_3($gameSkillType, $extra, $time) {
        $this->jinit_Object_0();
        $this->initFields_GameSkill();
        $this->setGameSkillType_1($gameSkillType);
        $this->setExtra_1($extra);
        $this->setTime_1($time);
        $this->vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        self::$hashMap->put_2((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->getGameSkillType_0()->getName_0())->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($extra)->toString_0(), $this);
        return $this;
    }
    public function getGameSkillType_0() {
        return $this->gameSkillType;
    }
    public function setGameSkillType_1($gameSkillType) {
        $this->gameSkillType = $gameSkillType;
    }
    public function getExtra_0() {
        return $this->extra;
    }
    public function setExtra_1($extra) {
        $this->extra = $extra;
    }
    public function getTime_0() {
        return $this->time;
    }
    public function setTime_1($time) {
        $this->time = $time;
    }
    public function addProperty_1($gameSkillPropertyInterface) {
        $this->vector->add_1($gameSkillPropertyInterface);
    }
    public function getProperties_0() {
        return $this->vector;
    }
    public static function getInstance_2($gameSkillType, $extra) {
        return self::$hashMap->get_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($gameSkillType->getName_0())->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->append_1($extra)->toString_0());
    }
    public function toString_0() {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->GAME_SKILL_LABEL);
        $stringBuffer->append_1($this->getGameSkillType_0()->toString_0());
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($this->EXTRA_LABEL);
        $stringBuffer->append_1($this->getExtra_0());
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($this->TIME_LABEL);
        $stringBuffer->appendlong_1($this->getTime_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\input\automation\module\game\skill\GameSkill::jclinit();

