<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\activity;

class MidletActivityBase extends \android\app\Activity implements \org\allbinary\game\configuration\event\GameFeatureListenerInterface, \org\allbinary\game\configuration\event\GameInitializedListenerInterface, \org\allbinary\android\activity\SimpleProgressActivityInterface, \org\allbinary\android\activity\KeyInputViewCompositeInterface, \org\allbinary\android\GenericMotionEventVerifyInterface {
    public static $jci_MidletActivityBase = false;

    public static function jclinit() {
        if (self::$jci_MidletActivityBase) {
            return;
        }
        self::$jci_MidletActivityBase = true;
    }

    public function initFields_MidletActivityBase() {
        return $this;
    }

    public function jinit_MidletActivityBase_0() {
        $this->jinit_Activity_0();
        $this->initFields_MidletActivityBase();
        return $this;
    }
    public function onGameFeatureChange_1($gameFeatureEvent) {
    }
    public function onEvent_1($eventObject) {
    }
    public function onGameInitialized_1($gameInitializedEvent) {
    }
    public function onSetProgress_2($value, $text) {
    }
    public function onDismissProgress_1($animationSequence) {
    }
    public function onShowProgress_2($indeterminate, $animationSequence) {
    }
    public function getRootView_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getView_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setKeyInputView_1($keyInputView) {
    }
    public function onGenericMotionEvent_1($event) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\android\activity\MidletActivityBase::jclinit();

