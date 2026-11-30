<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class GameInputProcessorComposite extends \org\allbinary\game\input\PlayerGameInput {
    public $name = null;
    public $gameInputProcessorInterface = null;
    public $NAME_LABEL = null;
    public static $jci_GameInputProcessorComposite = false;

    public static function jclinit() {
        if (self::$jci_GameInputProcessorComposite) {
            return;
        }
        self::$jci_GameInputProcessorComposite = true;
    }

    public function initFields_GameInputProcessorComposite() {
        $this->NAME_LABEL = ' GameInputProcessorInterface: ';
        return $this;
    }
    public function jinit_GameInputProcessorComposite_2($name, $gameInputProcessorInterface) {
        $this->jinit_PlayerGameInput_3((new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0(), (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0(), -1);
        $this->initFields_GameInputProcessorComposite();
        $this->name = $name;
        $this->gameInputProcessorInterface = $gameInputProcessorInterface;
        return $this;
    }
    public function update_0() {
        try {
            $list = $this->getGameKeyEventList_0();
            $this->gameInputProcessorInterface->onInput_1($list);
        } catch (\Throwable $jxN68232) {
            $jcN68232 = \JR::caught($jxN68232);
            if (($jcN68232 instanceof \java\lang\Exception)) {
                $e = $jcN68232;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->UPDATE, $e);
            } else {
                throw $jxN68232;
            }
        }
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(parent::toString_0())->append_1($this->NAME_LABEL)->append_1($this->name)->toString_0();
    }
}

\org\allbinary\game\input\GameInputProcessorComposite::jclinit();

