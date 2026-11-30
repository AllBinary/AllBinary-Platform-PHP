<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\identification;

class BasicGroupFactory extends \java\lang\Object_ {
    public $NAME = null;
    public $NO_SUCH_GROUP = null;
    public $GOOD = null;
    public $ENEMY = null;
    public $ENEMY_ON_LEVEL = null;
    public $NONE = null;
    public $GOOD_ARRAY = null;
    public $ENEMY_ARRAY = null;
    public $ENEMY_ON_LEVEL_ARRAY = null;
    public $NONE_ARRAY = null;
    public static $jci_BasicGroupFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicGroupFactory) {
            return;
        }
        self::$jci_BasicGroupFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_BasicGroupFactory() {
        $this->NAME = 'GROUP_NAME';
        $this->NO_SUCH_GROUP = 'No Such Group: ';
        $this->GOOD = (new \org\allbinary\game\identification\Group())->jinit_Group_2('Good Guys', \JR::i16(0));
        $this->ENEMY = (new \org\allbinary\game\identification\Group())->jinit_Group_2('Bad Guys', \JR::i16(1));
        $this->ENEMY_ON_LEVEL = (new \org\allbinary\game\identification\Group())->jinit_Group_2('Bad Guys on Level', \JR::i16(2));
        $this->NONE = (new \org\allbinary\game\identification\Group())->jinit_Group_2('Not On A Team', \JR::i16(3));
        $this->GOOD_ARRAY = \JR::arr([$this->GOOD]);
        $this->ENEMY_ARRAY = \JR::arr([$this->ENEMY]);
        $this->ENEMY_ON_LEVEL_ARRAY = \JR::arr([$this->ENEMY, $this->ENEMY_ON_LEVEL]);
        $this->NONE_ARRAY = \JR::arr([$this->NONE]);
        return $this;
    }

    public function jinit_BasicGroupFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicGroupFactory();
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\identification\BasicGroupFactory())->jinit_BasicGroupFactory_0();
        }
        return self::$instance;
    }
}

\org\allbinary\game\identification\BasicGroupFactory::jclinit();

