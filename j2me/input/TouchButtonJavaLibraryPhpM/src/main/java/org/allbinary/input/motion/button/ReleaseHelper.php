<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class ReleaseHelper extends \java\lang\Object_ {
    public $touchButtonRecognizer = null;
    public static $jci_ReleaseHelper = false;

    public static function jclinit() {
        if (self::$jci_ReleaseHelper) {
            return;
        }
        self::$jci_ReleaseHelper = true;
    }

    public function initFields_ReleaseHelper() {
        return $this;
    }
    public function jinit_ReleaseHelper_1($touchButtonRecognizer) {
        $this->jinit_Object_0();
        $this->initFields_ReleaseHelper();
        $this->touchButtonRecognizer = $touchButtonRecognizer;
        return $this;
    }
    public function release_2($touchButtonInput, $deviceId) {
        $nextTouchButtonInput = null;
        $gameKeyEvent = null;
        $index = \JR::i32($this->touchButtonRecognizer->currentlyPressedTouchButtonSingleton->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $nextTouchButtonInput = $this->touchButtonRecognizer->currentlyPressedTouchButtonSingleton->get_1($index);
            $gameKeyEvent = $nextTouchButtonInput->getGameKeyEvent_0();
            $this->touchButtonRecognizer->upGameKeyEventHandler->fireEvent_1($gameKeyEvent);
            $this->touchButtonRecognizer->upGameKeyEventHandler->getInstanceForDevice_1($deviceId)->fireEvent_1($gameKeyEvent);
            $this->touchButtonRecognizer->currentlyPressedTouchButtonSingleton->removeAt_1($index);
        }
    }
}

\org\allbinary\input\motion\button\ReleaseHelper::jclinit();

