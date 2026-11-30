<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\activity;

class NullProgressActivity extends \java\lang\Object_ implements \org\allbinary\android\activity\ProgressActivityInterface {
    public static $jci_NullProgressActivity = false;
    public static $NULL_PROGRESS_ACTIVITY = null;

    public static function jclinit() {
        if (self::$jci_NullProgressActivity) {
            return;
        }
        self::$jci_NullProgressActivity = true;
        self::$NULL_PROGRESS_ACTIVITY = (new \org\allbinary\android\activity\NullProgressActivity())->jinit_NullProgressActivity_0();
    }

    public function initFields_NullProgressActivity() {
        return $this;
    }

    public function jinit_NullProgressActivity_0() {
        $this->jinit_Object_0();
        $this->initFields_NullProgressActivity();
        return $this;
    }
    public function runOnUiThread_1($action) {
    }
    public function onDismissTitleProgressBar_0() {
    }
    public function onShowTitleProgressBar_2($value, $indeterminate) {
    }
    public function onTitleProgressBarSetProgress_1($value) {
    }
}

\org\allbinary\android\activity\NullProgressActivity::jclinit();

