<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class InputProcessor extends \java\lang\Object_ {
    public $gameInputStrings = null;
    public static $jci_InputProcessor = false;

    public static function jclinit() {
        if (self::$jci_InputProcessor) {
            return;
        }
        self::$jci_InputProcessor = true;
    }

    public function initFields_InputProcessor() {
        $this->gameInputStrings = \org\allbinary\game\input\GameInputStrings::getInstance_0();
        return $this;
    }

    public function jinit_InputProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_InputProcessor();
        return $this;
    }
    public function keyPressedByDevice_2($keyCode, $deviceId) {
    }
    public function keyReleasedByDevice_3($canvas, $keyCode, $deviceId) {
    }
}

\org\allbinary\game\input\InputProcessor::jclinit();

