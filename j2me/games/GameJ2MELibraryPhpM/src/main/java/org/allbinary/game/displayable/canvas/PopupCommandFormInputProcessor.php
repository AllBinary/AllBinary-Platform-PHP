<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class PopupCommandFormInputProcessor extends \org\allbinary\game\displayable\canvas\CommandFormInputProcessor {
    public static $jci_PopupCommandFormInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_PopupCommandFormInputProcessor) {
            return;
        }
        self::$jci_PopupCommandFormInputProcessor = true;
    }

    public function initFields_PopupCommandFormInputProcessor() {
        return $this;
    }
    public function jinit_PopupCommandFormInputProcessor_5($gameKeyEventList, $playerInputId, $gameCanvas, $form, $popupMenuInputProcessor) {
        $this->jinit_CommandFormInputProcessor_4($gameKeyEventList, $playerInputId, $gameCanvas, $form);
        $this->initFields_PopupCommandFormInputProcessor();
        return $this;
    }
    public function processInput_1($key) {
        return parent::processInput_1($key);
    }
    public function processMotionInput_1($motionGestureEvent) {
        parent::processMotionInput_1($motionGestureEvent);
    }
}

\org\allbinary\game\displayable\canvas\PopupCommandFormInputProcessor::jclinit();

