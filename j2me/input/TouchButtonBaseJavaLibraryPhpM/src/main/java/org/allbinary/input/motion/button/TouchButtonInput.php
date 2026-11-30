<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonInput extends \org\allbinary\game\input\Input implements \org\allbinary\game\input\GameKeyEventSourceInterface {
    public $logUtil = null;
    public $gameKeyEventFactory = null;
    public $TOUCH_BUTTON_SOURCE_ID = 0;
    public $gameKeyEvent = null;
    public static $jci_TouchButtonInput = false;

    public static function jclinit() {
        if (self::$jci_TouchButtonInput) {
            return;
        }
        self::$jci_TouchButtonInput = true;
    }

    public function initFields_TouchButtonInput() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->gameKeyEventFactory = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0();
        $this->TOUCH_BUTTON_SOURCE_ID = $this->gameKeyEventFactory->TOUCH_BUTTON_SOURCE_ID;
        $this->gameKeyEvent = \org\allbinary\game\input\event\GameKeyEvent::$NONE;
        return $this;
    }
    public function jinit_TouchButtonInput_2($id, $name) {
        $this->jinit_Input_2($id, $name);
        $this->initFields_TouchButtonInput();
        $inputFactory = \org\allbinary\game\input\InputFactory::getInstance_0();
        $inputFactory->add_2($this->getId_0(), $this);
        return $this;
    }
    public function update_1($inputToGameKeyMapping) {
        try {
            $gameKey = $inputToGameKeyMapping->getInstance_1($this->getId_0());
            $this->gameKeyEvent = $this->gameKeyEventFactory->getInstanceForInput_2($this, $gameKey);
        } catch (\Throwable $jxN69208) {
            $jcN69208 = \JR::caught($jxN69208);
            if (($jcN69208 instanceof \java\lang\Exception)) {
                $e = $jcN69208;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->UPDATE, $e);
            } else {
                throw $jxN69208;
            }
        }
    }
    public function getSourceId_0() {
        return $this->TOUCH_BUTTON_SOURCE_ID;
    }
    public function getGameKeyEvent_0() {
        return $this->gameKeyEvent;
    }
}

\org\allbinary\input\motion\button\TouchButtonInput::jclinit();

