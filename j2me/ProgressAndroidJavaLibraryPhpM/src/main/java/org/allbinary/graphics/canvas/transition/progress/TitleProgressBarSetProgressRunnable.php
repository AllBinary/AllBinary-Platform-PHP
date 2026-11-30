<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\canvas\transition\progress;

class TitleProgressBarSetProgressRunnable extends \org\allbinary\graphics\canvas\transition\progress\ProgressRunnable {
    public $logUtil = null;
    public static $jci_TitleProgressBarSetProgressRunnable = false;

    public static function jclinit() {
        if (self::$jci_TitleProgressBarSetProgressRunnable) {
            return;
        }
        self::$jci_TitleProgressBarSetProgressRunnable = true;
    }

    public function initFields_TitleProgressBarSetProgressRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TitleProgressBarSetProgressRunnable_2($midletActivity, $progressCanvas) {
        $this->jinit_ProgressRunnable_2($midletActivity, $progressCanvas);
        $this->initFields_TitleProgressBarSetProgressRunnable();
        return $this;
    }
    public function run_0() {
        try {
            $this->midletActivity->onSetProgress_2(\JR::d2i($this->progressCanvas->getValue_0()), $this->progressCanvas->getText_0());
        } catch (\Throwable $jxN79349) {
            $jcN79349 = \JR::caught($jxN79349);
            if (($jcN79349 instanceof \java\lang\Exception)) {
                $e = $jcN79349;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
            } else {
                throw $jxN79349;
            }
        }
    }
}

\org\allbinary\graphics\canvas\transition\progress\TitleProgressBarSetProgressRunnable::jclinit();

