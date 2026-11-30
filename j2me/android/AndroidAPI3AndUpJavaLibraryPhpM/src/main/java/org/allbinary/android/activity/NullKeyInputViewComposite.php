<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\activity;

class NullKeyInputViewComposite extends \java\lang\Object_ implements \org\allbinary\android\activity\KeyInputViewCompositeInterface {
    public static $jci_NullKeyInputViewComposite = false;
    public static $NULL_KEY_INPUT_VIEW_COMPOSITE = null;

    public static function jclinit() {
        if (self::$jci_NullKeyInputViewComposite) {
            return;
        }
        self::$jci_NullKeyInputViewComposite = true;
        self::$NULL_KEY_INPUT_VIEW_COMPOSITE = (new \org\allbinary\android\activity\NullKeyInputViewComposite())->jinit_NullKeyInputViewComposite_0();
    }

    public function initFields_NullKeyInputViewComposite() {
        return $this;
    }

    public function jinit_NullKeyInputViewComposite_0() {
        $this->jinit_Object_0();
        $this->initFields_NullKeyInputViewComposite();
        return $this;
    }
    public function setKeyInputView_1($keyInputView) {
    }
    public function getRootView_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getView_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function runOnUiThread_1($action) {
    }
}

\org\allbinary\android\activity\NullKeyInputViewComposite::jclinit();

