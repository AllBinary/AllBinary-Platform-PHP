<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialGameInputFactory extends \java\lang\Object_ {
    public static $jci_SpecialGameInputFactory = false;
    public static $NO_SPECIAL_GAME_INPUT = null;

    public static function jclinit() {
        if (self::$jci_SpecialGameInputFactory) {
            return;
        }
        self::$jci_SpecialGameInputFactory = true;
        self::$NO_SPECIAL_GAME_INPUT = (new \org\allbinary\game\layer\special\SpecialGameInput())->jinit_SpecialGameInput_0();
    }

    public function initFields_SpecialGameInputFactory() {
        return $this;
    }

    public function jinit_SpecialGameInputFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SpecialGameInputFactory();
        return $this;
    }
}

\org\allbinary\game\layer\special\SpecialGameInputFactory::jclinit();

