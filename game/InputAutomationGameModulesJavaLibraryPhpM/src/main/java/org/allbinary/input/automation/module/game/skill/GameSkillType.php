<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\game\skill;

class GameSkillType extends \java\lang\Object_ {
    public $SPELL_GAME_SKILL_TYPE = null;
    public $name = null;
    public static $jci_GameSkillType = false;
    public static $MANA = null;
    public static $REPLENISH = null;
    public static $TIMED = null;
    public static $ATTACK = null;
    public static $TRANSPORT = null;

    public static function jclinit() {
        if (self::$jci_GameSkillType) {
            return;
        }
        self::$jci_GameSkillType = true;
        self::$MANA = (new \org\allbinary\input\automation\module\game\skill\GameSkillType())->jinit_GameSkillType_1('Mana');
        self::$REPLENISH = (new \org\allbinary\input\automation\module\game\skill\GameSkillType())->jinit_GameSkillType_1('Replenish');
        self::$TIMED = (new \org\allbinary\input\automation\module\game\skill\GameSkillType())->jinit_GameSkillType_1('Timed');
        self::$ATTACK = (new \org\allbinary\input\automation\module\game\skill\GameSkillType())->jinit_GameSkillType_1('Attack');
        self::$TRANSPORT = (new \org\allbinary\input\automation\module\game\skill\GameSkillType())->jinit_GameSkillType_1('Transport');
    }

    public function initFields_GameSkillType() {
        $this->SPELL_GAME_SKILL_TYPE = 'SpellGameSkillType: ';
        return $this;
    }
    public function jinit_GameSkillType_1($name) {
        $this->jinit_Object_0();
        $this->initFields_GameSkillType();
        $this->setName_1($name);
        return $this;
    }
    public function getName_0() {
        return $this->name;
    }
    public function setName_1($name) {
        $this->name = $name;
    }
    public function toString_0() {
        return (\JR::s($this->SPELL_GAME_SKILL_TYPE) . \JR::s($this->getName_0()));
    }
}

\org\allbinary\input\automation\module\game\skill\GameSkillType::jclinit();

