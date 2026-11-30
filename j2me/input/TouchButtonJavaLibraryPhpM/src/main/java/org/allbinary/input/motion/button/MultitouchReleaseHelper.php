<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class MultitouchReleaseHelper extends \org\allbinary\input\motion\button\ReleaseHelper {
    public static $jci_MultitouchReleaseHelper = false;

    public static function jclinit() {
        if (self::$jci_MultitouchReleaseHelper) {
            return;
        }
        self::$jci_MultitouchReleaseHelper = true;
    }

    public function initFields_MultitouchReleaseHelper() {
        return $this;
    }
    public function jinit_MultitouchReleaseHelper_1($touchButtonRecognizer) {
        $this->jinit_ReleaseHelper_1($touchButtonRecognizer);
        $this->initFields_MultitouchReleaseHelper();
        return $this;
    }
    public function release_2($touchButtonInput, $deviceId) {
        $cancelTouchButtonInput = \org\allbinary\input\motion\button\CancelTouchButtonInputFactory::getInstance_0()->getCancel_1($touchButtonInput);
        $nextTouchButtonInput = null;
        $gameKeyEvent = null;
        $index = \JR::i32($this->touchButtonRecognizer->currentlyPressedTouchButtonSingleton->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $nextTouchButtonInput = $this->touchButtonRecognizer->currentlyPressedTouchButtonSingleton->get_1($index);
            if (($cancelTouchButtonInput === $nextTouchButtonInput)) {
                $gameKeyEvent = $nextTouchButtonInput->getGameKeyEvent_0();
                $this->touchButtonRecognizer->upGameKeyEventHandler->fireEvent_1($gameKeyEvent);
                $this->touchButtonRecognizer->upGameKeyEventHandler->getInstanceForDevice_1($deviceId)->fireEvent_1($gameKeyEvent);
                $this->touchButtonRecognizer->currentlyPressedTouchButtonSingleton->removeAt_1($index);
            }
        }
    }
}

\org\allbinary\input\motion\button\MultitouchReleaseHelper::jclinit();

