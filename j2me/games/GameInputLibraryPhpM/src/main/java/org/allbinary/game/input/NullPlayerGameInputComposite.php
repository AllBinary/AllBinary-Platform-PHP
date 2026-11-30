<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class NullPlayerGameInputComposite extends \java\lang\Object_ implements \org\allbinary\game\input\PlayerGameInputCompositeInterface {
    public static $jci_NullPlayerGameInputComposite = false;
    public static $NULL_PLAYER_GAME_INPUT_COMPOSITE = null;

    public static function jclinit() {
        if (self::$jci_NullPlayerGameInputComposite) {
            return;
        }
        self::$jci_NullPlayerGameInputComposite = true;
        self::$NULL_PLAYER_GAME_INPUT_COMPOSITE = (new \org\allbinary\game\input\NullPlayerGameInputComposite())->jinit_NullPlayerGameInputComposite_0();
    }

    public function initFields_NullPlayerGameInputComposite() {
        return $this;
    }

    public function jinit_NullPlayerGameInputComposite_0() {
        $this->jinit_Object_0();
        $this->initFields_NullPlayerGameInputComposite();
        return $this;
    }
    public function getName_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function processInput_1($layerManager) {
    }
    public function initInputProcessors_0() {
    }
    public function getPlayerGameInput_0() {
        return \org\allbinary\game\input\NoPlayerGameInput::getInstance_0();
    }
}

\org\allbinary\game\input\NullPlayerGameInputComposite::jclinit();

