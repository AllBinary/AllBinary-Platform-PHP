<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\canvas\transition\progress;

class ProgressRunnable extends \org\allbinary\thread\ARunnable {
    public $midletActivity = null;
    public $progressCanvas = null;
    public static $jci_ProgressRunnable = false;

    public static function jclinit() {
        if (self::$jci_ProgressRunnable) {
            return;
        }
        self::$jci_ProgressRunnable = true;
    }

    public function initFields_ProgressRunnable() {
        return $this;
    }
    public function jinit_ProgressRunnable_2($midletActivity, $progressCanvas) {
        $this->jinit_ARunnable_0();
        $this->initFields_ProgressRunnable();
        $midletActivity2 = $midletActivity;
        $this->midletActivity = $midletActivity2;
        $this->progressCanvas = $progressCanvas;
        return $this;
    }
    public function run_0() {
    }
}

\org\allbinary\graphics\canvas\transition\progress\ProgressRunnable::jclinit();

