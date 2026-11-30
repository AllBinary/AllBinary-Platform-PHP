<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\persistance;

class GameDifficultyFactory extends \java\lang\Object_ {
    public $level = 0;
    public static $jci_GameDifficultyFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameDifficultyFactory) {
            return;
        }
        self::$jci_GameDifficultyFactory = true;
        self::$instance = (new \org\allbinary\game\configuration\persistance\GameDifficultyFactory())->jinit_GameDifficultyFactory_0();
    }

    public function initFields_GameDifficultyFactory() {
        $this->level = 0;
        return $this;
    }

    public function jinit_GameDifficultyFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameDifficultyFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function setLevel_1($level) {
        $this->level = $level;
    }
    public function getLevel_0() {
        return $this->level;
    }
}

\org\allbinary\game\configuration\persistance\GameDifficultyFactory::jclinit();

