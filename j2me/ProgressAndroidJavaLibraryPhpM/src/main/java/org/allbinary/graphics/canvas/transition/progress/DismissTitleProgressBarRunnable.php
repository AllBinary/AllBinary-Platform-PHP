<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\canvas\transition\progress;

class DismissTitleProgressBarRunnable extends \org\allbinary\graphics\canvas\transition\progress\ProgressRunnable {
    public $logUtil = null;
    public $ZOOM_OUT_AND_IN = null;
    public static $jci_DismissTitleProgressBarRunnable = false;

    public static function jclinit() {
        if (self::$jci_DismissTitleProgressBarRunnable) {
            return;
        }
        self::$jci_DismissTitleProgressBarRunnable = true;
    }

    public function initFields_DismissTitleProgressBarRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->ZOOM_OUT_AND_IN = \JR::arr([\org\allbinary\animation\transition\TransistionTypes::getInstance_0()->ZOOM_OUT, \org\allbinary\animation\transition\TransistionTypes::getInstance_0()->ZOOM_IN]);
        return $this;
    }
    public function jinit_DismissTitleProgressBarRunnable_2($midletActivity, $progressCanvas) {
        $this->jinit_ProgressRunnable_2($midletActivity, $progressCanvas);
        $this->initFields_DismissTitleProgressBarRunnable();
        return $this;
    }
    public function run_0() {
        try {
            $this->midletActivity->onDismissProgress_1($this->ZOOM_OUT_AND_IN);
        } catch (\Throwable $jxN79538) {
            $jcN79538 = \JR::caught($jxN79538);
            if (($jcN79538 instanceof \java\lang\Exception)) {
                $e = $jcN79538;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
            } else {
                throw $jxN79538;
            }
        }
    }
}

\org\allbinary\graphics\canvas\transition\progress\DismissTitleProgressBarRunnable::jclinit();

