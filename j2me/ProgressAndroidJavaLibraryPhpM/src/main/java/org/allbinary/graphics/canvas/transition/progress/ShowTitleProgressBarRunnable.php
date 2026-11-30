<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\canvas\transition\progress;

class ShowTitleProgressBarRunnable extends \org\allbinary\graphics\canvas\transition\progress\ProgressRunnable {
    public $logUtil = null;
    public $FADE_IN_HALF = null;
    public static $jci_ShowTitleProgressBarRunnable = false;

    public static function jclinit() {
        if (self::$jci_ShowTitleProgressBarRunnable) {
            return;
        }
        self::$jci_ShowTitleProgressBarRunnable = true;
    }

    public function initFields_ShowTitleProgressBarRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->FADE_IN_HALF = \JR::arr([\org\allbinary\animation\transition\TransistionTypes::getInstance_0()->FADE_IN_TO_HALF_ALPHA, \org\allbinary\animation\transition\TransistionTypes::getInstance_0()->FADE_IN_FROM_HALF_ALPHA]);
        return $this;
    }
    public function jinit_ShowTitleProgressBarRunnable_2($midletActivity, $progressCanvas) {
        $this->jinit_ProgressRunnable_2($midletActivity, $progressCanvas);
        $this->initFields_ShowTitleProgressBarRunnable();
        return $this;
    }
    public function run_0() {
        try {
            $this->midletActivity->onShowProgress_2(false, $this->FADE_IN_HALF);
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

\org\allbinary\graphics\canvas\transition\progress\ShowTitleProgressBarRunnable::jclinit();

